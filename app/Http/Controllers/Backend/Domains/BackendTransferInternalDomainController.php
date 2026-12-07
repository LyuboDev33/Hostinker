<?php

namespace App\Http\Controllers\Backend\Domains;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\InternalDomainTransfer;
use App\Models\Domain;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BackendTransferInternalDomainController extends Controller
{
    /**
     * Find the recipient of the domain transfer.
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function findUser(Request $request): JsonResponse
    {
        $request->validate([
            'domain_id' => 'required|integer',
            'recipient_email' => 'required|email|max:255',
        ]);

        $domain = Domain::where('user_id', $request->user()->id)->findOrFail($request->domain_id);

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
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function initiateTransfer(Request $request): JsonResponse
    {
        $request->validate([
            'domain_id' => 'required|integer',
            'recipient_id' => 'required|integer',
            'recipient_email' => 'required|email|max:255',
        ]);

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
                'message' => 'Заявката за трансфер беше създадена успешно. Очаква се потвърждение от получателя.',
            ], 201);

        });
    }
}
