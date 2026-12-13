<?php

namespace App\Services\Dashboard\Domains;

use App\Models\Dashboard\InternalDomainTransfer;
use App\Models\Domain;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InternalDomainTransferService
{
    /**
     * Find the recipient of the domain transfer.
     */
    public function findUser(Request $request): JsonResponse
    {
        $domain = Domain::where('user_id', $request->user()->id)
            ->findOrFail($request->domain_id);

        $recipient = User::where('email', $request->recipient_email)
            ->where('id', '!=', $request->user()->id)
            ->first();

        if (!$recipient) {
            return response()->json([
                'message' => 'Не е намерен валиден потребител с този имейл адрес.',
            ], 404);
        }

        return response()->json([
            'recipient' => [
                'id' => $recipient->id,
                'name' => $recipient->name,
                'email' => $recipient->email,
            ],
            'domain_name' => $domain->domain_name,
        ]);
    }

    /**
     * Initiate an internal domain transfer.
     */
    public function initiateTransfer(Request $request): JsonResponse
    {
        $recipient = User::where('email', $request->recipient_email)
            ->where('id', '!=', $request->user()->id)
            ->findOrFail($request->recipient_id);

        return DB::transaction(function () use ($request, $recipient) {

            $domain = Domain::where('user_id', $request->user()->id)
                ->lockForUpdate()
                ->findOrFail($request->domain_id);

            if ($domain->internalTransfers()->where('status', InternalDomainTransfer::STATUS_PENDING)->exists()) {
                return response()->json([
                    'message' => 'Вече има активна заявка за трансфер на този домейн.',
                ], 422);
            }

            InternalDomainTransfer::create([
                'domain_id' => $domain->id,
                'sender_id' => $request->user()->id,
                'recipient_id' => $recipient->id,
                'status' => InternalDomainTransfer::STATUS_PENDING,
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Заявката за трансфер беше създадена успешно. Очаква се потвърждение от получателя.',
            ], 201);
        });
    }

    /** Accept an internal domain transfer */
    public function acceptTransfer(Request $request, InternalDomainTransfer $internalDomainTransfer): RedirectResponse
    {
        abort_unless($internalDomainTransfer->recipient_id === $request->user()->id, 403);

        return DB::transaction(function () use ($request, $internalDomainTransfer) {

            $domain = Domain::lockForUpdate()->findOrFail($internalDomainTransfer->domain_id);

            $transfer = InternalDomainTransfer::lockForUpdate()->findOrFail($internalDomainTransfer->id);

            if ($transfer->status !== InternalDomainTransfer::STATUS_PENDING) {
                return redirect()->route('backend.domain.index')->with('error', 'Тази заявка за трансфер вече не е активна.');
            }

            if ($domain->user_id !== $transfer->sender_id) {
                return redirect()->route('backend.domain.index')->with('error', 'Собственикът на домейна е променен. Трансферът не може да бъде завършен.');
            }

            $domain->user_id = $request->user()->id;
            $domain->save();

            $transfer->update([
                'status' => InternalDomainTransfer::STATUS_COMPLETED,
                'accepted_at' => now(),
                'completed_at' => now(),
            ]);

            return redirect()->route('backend.domain.index')->with('success', 'Трансферът беше завършен успешно. Домейнът вече е във вашия акаунт.');
        });
    }

    /** Reject an internal domain transfer */
    public function rejectTransfer(Request $request, InternalDomainTransfer $internalDomainTransfer): RedirectResponse
    {
        abort_unless($internalDomainTransfer->recipient_id === $request->user()->id, 403);

        $updated = InternalDomainTransfer::whereKey($internalDomainTransfer->id)
            ->where('status', InternalDomainTransfer::STATUS_PENDING)
            ->update([
                'status' => InternalDomainTransfer::STATUS_REJECTED,
            ]);

        if (!$updated) {
            return redirect()->route('backend.domain.index')->with('error', 'Тази заявка за трансфер вече не е активна.');
        }

        return redirect()->route('backend.domain.index')->with('success', 'Заявката за трансфер беше отказана успешно.');
    }
}
