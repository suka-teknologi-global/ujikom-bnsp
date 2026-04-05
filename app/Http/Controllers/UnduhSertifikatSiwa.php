<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UnduhSertifikatSiwa extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $filename = $request->route('filename');

        if (!$filename || basename($filename) !== $filename) {
            abort(404);
        }

        $path = 'unduhan-sertifikat/' . $filename;

        if (!Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return Storage::disk('public')->download($path);
    }
}
