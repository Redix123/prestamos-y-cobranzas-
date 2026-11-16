<?php

namespace App\Http\Controllers;

use App\Models\CustomerDocument;
use Illuminate\Support\Facades\Storage;

class CustomerDocumentController extends Controller
{
    public function download(\App\Models\Customer $customer, CustomerDocument $document)
    {
        abort_unless($document->customer_id === $customer->id, 404);

        if (!Storage::disk('local')->exists($document->storage_path)) {
            abort(404);
        }

        return Storage::disk('local')->download($document->storage_path, $document->original_filename);
    }
}