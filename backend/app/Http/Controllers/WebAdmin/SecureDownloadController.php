<?php

namespace App\Http\Controllers\WebAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class SecureDownloadController extends Controller
{
    /**
     * Protcted download for vendor and admin.
     * Path: storage/app/public/... (currently)
     * We will serve from Storage to ensure only authed users can access.
     */
    public function download(Request $request)
    {
        $path = $request->query('path');

        if (!$path || !Storage::exists($path)) {
            abort(404, 'File not found');
        }

        // Basic protection: must be logged in as Admin
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Unauthorized access to tender documents');
        }

        return Storage::download($path);
    }
}
