<?php

namespace App\Services\Admin;

use App\Models\Admin\HostingPlan;
use Carbon\Carbon;
use DOMDocument;
use Illuminate\Http\Response;
use RuntimeException;
use Stripe\StripeClient;

class AuditFileService
{

    /** This number is used calculate the VAT % of each sell */
    private const VAT_PERCENT = 20;

    /**
     * Return the global Stripe client.
     *
     * @return \Stripe\StripeClient
     */
    private function stripe(): \Stripe\StripeClient
    {
        return new \Stripe\StripeClient(env('STRIPE_SECRET'));
    }

    /**
     * Download the XML audit file for the previous month.
     *
     * @return Response
     */
    public function downloadStaticXML(): Response
    {
        $now = Carbon::now('Europe/Sofia');

        $stripe = $this->stripe();

        /** Retrieve the previous month's date range. */

        $startOfLastMonth = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $endOfPreviousMonth = $now->copy()->subMonthNoOverflow()->endOfMonth();


        /** Retrieve the data for this month. */
        // $startOfLastMonth = $now->copy()->startOfMonth();
        // $startOfCurrentMonth = $now->copy()->addMonthNoOverflow()->startOfMonth();

        $successfulPayments = [];

        /** Retrieve all hosting plans. */
        $hostingPlans = HostingPlan::get();

        /** Retrieve all Stripe PaymentIntents. */
        $transactions = $stripe->paymentIntents->all([
            'limit' => 100,

            'created' => [
                'gte' => $startOfLastMonth->timestamp,
                'lt' => $endOfPreviousMonth->timestamp,
            ],
        ]);

        foreach ($transactions->autoPagingIterator() as $transaction) {

            /** Only retrieve successful payments. */
            if ($transaction->status !== 'succeeded') {
                continue;
            }

            /** Validate the payment currency. */
            if ($transaction->currency !== 'eur') {
                throw new RuntimeException(
                    'Плащането не отговаря на текущата структура на одиторския файл.'
                );
            }

            /** Retrieve the original payment description. */
            $productName = $transaction->description ?? '';
            $priceId = null;
            $billingReason = null;

            /** Retrieve the Checkout Session associated with the payment. */
            $checkoutSession = $stripe->checkout->sessions->all([
                'payment_intent' => $transaction->id,
                'limit' => 1,
                'expand' => [
                    'data.line_items',
                ],
            ])->data[0] ?? null;

            if ($checkoutSession) {

                $lineItems = $checkoutSession->line_items->data ?? [];

                /** This template currently supports one product per payment. */
                if (
                    count($lineItems) !== 1 ||
                    $lineItems[0]->quantity !== 1 ||
                    $lineItems[0]->amount_total !== $transaction->amount_received ||
                    ($checkoutSession->total_details->amount_discount ?? 0) > 0
                ) {
                    throw new RuntimeException(
                        'Плащането не отговаря на текущата структура на одиторския файл.'
                    );
                }

                $productName = $lineItems[0]->description;
                $priceId = $lineItems[0]->price->id ?? null;
            } else {

                /** Retrieve the invoice associated with the payment. */
                $invoicePayments = $stripe->invoicePayments->all([
                    'payment' => [
                        'type' => 'payment_intent',
                        'payment_intent' => $transaction->id,
                    ],
                    'status' => 'paid',
                    'limit' => 2,
                ]);

                $invoicePayment = $invoicePayments->data[0] ?? null;

                if ($invoicePayment) {

                    if (count($invoicePayments->data) !== 1) {
                        throw new RuntimeException(
                            'Плащането е свързано с повече от една фактура.'
                        );
                    }

                    $invoice = $stripe->invoices->retrieve(
                        $invoicePayment->invoice
                    );

                    $billingReason = $invoice->billing_reason;

                    /** Retrieve the positive invoice items. */
                    $lineItems = collect($invoice->lines->data)
                        ->filter(fn($item) => $item->amount > 0)
                        ->values();

                    if (
                        $invoice->lines->has_more ||
                        $lineItems->count() !== 1 ||
                        (int) $invoicePayment->amount_paid !== (int) $transaction->amount_received
                    ) {
                        throw new RuntimeException(
                            'Фактурата не отговаря на текущата структура на одиторския файл.'
                        );
                    }

                    $lineItem = $lineItems->first();

                    $productName = $lineItem->description ?? $productName;

                    $priceId = $lineItem->pricing->price_details->price
                        ?? $lineItem->price->id
                        ?? null;
                }
            }

            /** Check whether the purchased product is a hosting plan. */
            $hostingPlan = $hostingPlans->first(function ($plan) use ($productName, $priceId) {

                if (
                    $priceId &&
                    in_array($priceId, [
                        $plan->stripe_price,
                        $plan->stripe_price_renewal,
                    ], true)
                ) {
                    return true;
                }

                return mb_stripos($productName, $plan->name) !== false;
            });

            /** Format the hosting plan description. */
            if ($hostingPlan) {

                switch ($billingReason) {

                    case 'subscription_update':
                        $productName = 'Промяна на хостинг план ' . $hostingPlan->name;
                        break;

                    case 'subscription_cycle':
                        $productName = 'Подновяване на хостинг план ' . $hostingPlan->name;
                        break;

                    default:
                        $productName = 'Закупуване на хостинг план ' . $hostingPlan->name;
                        break;
                }
            }

            /** Ensure that the payment has a product description. */
            if (empty($productName)) {
                throw new RuntimeException(
                    'Липсва описание на плащане: ' . $transaction->id
                );
            }

            /** Format the transaction date. */
            $dateTime = Carbon::createFromTimestamp(
                $transaction->created,
                'Europe/Sofia'
            );

            /** Calculate the amounts in cents. */
            $productAmount = (int) $transaction->amount_received;

            $productBeforeVAT = (int) round(
                $productAmount / (1 + self::VAT_PERCENT / 100)
            );

            $calculatedVAT = $productAmount - $productBeforeVAT;

            /** Generate temporary document and order numbers for testing. */
            $orderNumber = str_pad(
                count($successfulPayments) + 1,
                10,
                '0',
                STR_PAD_LEFT
            );

            /** Prepare the order information for the XML file. */
            $successfulPayments[] = [
                'order_number' => $orderNumber,
                'order_date' => $dateTime->toDateString(),

                'document_number' => $orderNumber,
                'document_date' => $dateTime->toDateString(),

                'product_name' => $productName,
                'product_quantity' => '1.00',

                'product_price' => $this->formatAmount(
                    $productBeforeVAT
                ),

                'vat_percent' => self::VAT_PERCENT,

                'vat_amount' => $this->formatAmount(
                    $calculatedVAT
                ),

                'total_amount' => $this->formatAmount(
                    $productAmount
                ),

                'discount' => '0.00',

                'transaction_id' => $transaction->id,
            ];
        }

    // dd($successfulPayments);

        /** Generate the XML content. */
        $xml = view('xml-document', [
            'orders' => $successfulPayments,
            'creationDate' => $now->toDateString(),
            'month' => $startOfLastMonth->format('m'),
            'year' => $startOfLastMonth->format('Y'),
        ])->render();

        /** Fix the encoding before parsing the XML. */
        $xml = str_replace(
            'encoding="Windows-1251"',
            'encoding="UTF-8"',
            $xml
        );

        /** Convert the XML to Windows-1251 encoding. */
        $document = new DOMDocument('1.0', 'UTF-8');

        $document->preserveWhiteSpace = false;
        $document->formatOutput = true;

        if (!$document->loadXML($xml, LIBXML_NONET)) {
            throw new RuntimeException(
                'Неуспешно генериране на XML файла.'
            );
        }

        $document->encoding = 'Windows-1251';

        $xmlContent = $document->saveXML();

        if ($xmlContent === false) {
            throw new RuntimeException(
                'Неуспешно преобразуване на XML файла.'
            );
        }

        $filename = 'HostFox-audit-preview-' . $startOfLastMonth->format('Y-m') . '.xml';

        /** Download the generated XML document. */
        return response($xmlContent, 200, [
            'Content-Type' => 'application/xml; charset=Windows-1251',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Format an amount from cents to euros.
     *
     * @param int $amount
     * @return string
     */
    private function formatAmount(int $amount): string
    {
        return number_format($amount / 100, 2, '.', '');
    }
}
