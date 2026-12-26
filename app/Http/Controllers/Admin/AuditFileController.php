<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Admin\AuditFileService;
use Illuminate\Http\Response;

class AuditFileController extends Controller
{
    public function __construct(
        private readonly AuditFileService $auditFileService
    ) {}

    /**
     * Display the XML audit file page.
     */
    public function xml()
    {
        return view('admin.audit-xml-file');
    }

    /**
     * Download the XML audit file.
     *
     * @return Response
     */
    public function downloadStaticXML(): Response
    {
        return $this->auditFileService->downloadStaticXML();
    }
}
