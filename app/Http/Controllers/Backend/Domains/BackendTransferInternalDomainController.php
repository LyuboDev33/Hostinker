<?php

namespace App\Http\Controllers\Backend\Domains;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\InternalDomainTransfer;
use App\Services\Dashboard\Domains\InternalDomainTransferService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BackendTransferInternalDomainController extends Controller
{
    public function __construct(
        private InternalDomainTransferService $internalDomainTransferService
    ) {}

    /**
     * Find the recipient of the domain transfer through AJAX request.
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

        return $this->internalDomainTransferService->findUser($request);
    }

    /**
     * Initiate an internal domain transfer through AJAX request.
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

        return $this->internalDomainTransferService->initiateTransfer($request);
    }

    /**
     * Accept an internal domain transfer.
     */
    public function acceptTransfer(Request $request, InternalDomainTransfer $internalDomainTransfer)
    {
        return $this->internalDomainTransferService->acceptTransfer($request, $internalDomainTransfer);
    }

    /**
     * Reject an internal domain transfer.
     */
    public function rejectTransfer(Request $request, InternalDomainTransfer $internalDomainTransfer)
    {
        return $this->internalDomainTransferService->rejectTransfer($request, $internalDomainTransfer);
    }
}
