<?php

namespace App\Http\Controllers;

use App\Models\Download;
use Illuminate\Support\Facades\Storage;

class DownloadController extends Controller
{
    public function show(string $token)
    {
        $download = Download::query()
            ->with(['order', 'productFile'])
            ->where('token', $token)
            ->firstOrFail();

        abort_unless($download->order->payment_status === 'paid', 403);
        abort_if($download->expires_at && $download->expires_at->isPast(), 403);
        abort_if($download->productFile->download_limit && $download->download_count >= $download->productFile->download_limit, 403);

        $path = $download->productFile->file_path;

        abort_unless($path && Storage::disk('local')->exists($path), 404, 'The product file is not available.');

        $download->increment('download_count');
        $download->update(['last_downloaded_at' => now()]);

        return Storage::disk('local')->download($path, $download->productFile->file_name);
    }
}
