<?php

namespace App\Http\Controllers\Backend\Domains;

use App\Models\DomainTransfer;
use App\Services\DomainService;
use App\Services\Payments\TransferDomainPaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;



class BackendTransferExternalDomainController {



     public function __construct(
        private readonly DomainService $domainService,
        private readonly TransferDomainPaymentService $transferDomainPaymentService
    ) {}

    /**
     * Show the domain transfer page.
     */
    public function transfer(Request $request)
    {
        $domainTransfer = $request->user()->domainTransfers()->find(session('domainTransferId'));

        $pendingTransfers = $request->user()->domainTransfers()
            ->whereIn('status', [
                DomainTransfer::STATUS_PENDING_PAYMENT,
                DomainTransfer::STATUS_AWAITING_EPP,
            ])
            ->latest()
            ->get();

        return view('Backend.domains.transfer', [
            'domainTransfer' => $domainTransfer,
            'pendingTransfers' => $pendingTransfers,
        ]);
    }


    /**
     * Check the domain transfer price and create the transfer record.
     */
    public function checkDomainTransferPricing(Request $request): RedirectResponse
    {
        $request->validate([
            'domainName' => 'required|string|max:253',
        ]);

        $domainName = Str::lower(trim($request->domainName));

        $domainTransfer = $request->user()->domainTransfers()->where('domain_name', $domainName)->first();

        if (!$domainTransfer) {
            $prices = $this->domainService->checkDomainPrice($domainName, [1]);
            $transferPrice = $prices[1]['transfer_price'] ?? null;

            if (!is_numeric($transferPrice) || $transferPrice <= 0) {
                throw ValidationException::withMessages([
                    'domainName' => 'Трансферът на този домейн не е наличен.',
                ]);
            }

            $domainTransfer = $request->user()->domainTransfers()->firstOrCreate(
                ['domain_name' => $domainName],
                [
                    'price' => round($transferPrice, 2),
                    'currency' => 'eur',
                    'is_paid' => false,
                    'status' => DomainTransfer::STATUS_PENDING_PAYMENT,
                ]
            );
        }

        if ($domainTransfer->is_paid) {
            return redirect()->route('backend.domain.transfer.epp', $domainTransfer->id);
        }

        return redirect()->route('backend.domain.transfer')->with('domainTransferId', $domainTransfer->id);
    }

    /**
     * Create a Stripe Checkout session.
     */
    public function createPayment(Request $request): RedirectResponse
    {
        return $this->transferDomainPaymentService->createPayment($request);
    }

    /**
     * Verify the domain transfer payment.
     */
    public function verifyPayment(Request $request): RedirectResponse
    {
        return $this->transferDomainPaymentService->verifyPayment($request);
    }

    /**
     * Display the EPP code page.
     */
    public function showEppCode(Request $request, DomainTransfer $domainTransfer)
    {
        abort_unless($domainTransfer->user_id === $request->user()->id, 403);

        if (!$domainTransfer->is_paid) {
            return redirect()->route('backend.domain.transfer')
                ->with('domainTransferId', $domainTransfer->id)
                ->with('transferError', 'Необходимо е първо да заплатите трансфера на домейна.');
        }

        if ($domainTransfer->status !== DomainTransfer::STATUS_AWAITING_EPP) {
            return redirect()->route('backend.domain.index');
        }

        return view('Backend.domains.apply-epp-code', [
            'domainTransfer' => $domainTransfer,
        ]);
    }

    /**
     * Submit the EPP code and initiate the domain transfer.
     *
     */
    public function applyEppCode(Request $request, DomainTransfer $domainTransfer): RedirectResponse
    {
        abort_unless($domainTransfer->user_id === $request->user()->id, 403);
        abort_unless($domainTransfer->is_paid, 403);
        abort_unless($domainTransfer->status === DomainTransfer::STATUS_AWAITING_EPP, 403);

        $request->validate([
            'epp_code' => 'required|string|max:255',
        ]);

        try {
            $response = $this->transferDomainPaymentService->createExternalTransfer($domainTransfer->domain_name, $request->epp_code);
        } catch (\RuntimeException $exception) {
            return back()->with('transferError', $exception->getMessage());
        }

        return redirect()->route('backend.domain.index')->with('success', 'Трансферът на домейна беше стартиран успешно.');
    }

    public function transferFailed () {
        Log::info("fucking failed bro");
    }


}
