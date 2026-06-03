<?php

namespace App\Http\Controllers;

use App\Models\Screenshot;
use Illuminate\Http\Request;
use Spatie\Browsershot\Browsershot;
use Spatie\LaravelPdf\Facades\Pdf;

class PrintController extends Controller
{
/**
 * Print multiple selected screenshots.
 */
public function bulkPrint(Request $request)
{
    // 1. Ensure IDs are treated as an array
    $ids = (array) $request->query('ids', []);
    
    // 2. Fetch and prepare screenshots with Base64 data
    $screenshots = Screenshot::whereIn('id', $ids)->get()->map(function ($item) {
        $path = storage_path('app/public/' . $item->image_path);
        
        if (file_exists($path)) {
            $type = pathinfo($path, PATHINFO_EXTENSION);
            $data = file_get_contents($path);
            // We attach the base64 string directly to the object for the view
            $item->base64_image = 'data:image/' . $type . ';base64,' . base64_encode($data);
        }
        return $item;
    });

    // 3. Render the view (Ensure your 'screenshot' blade uses $screenshot->base64_image)
    $html = view('screenshot', ['screenshots' => $screenshots])->render();

    // 4. Generate PDF with security bypass
    $pdfContent = \Spatie\Browsershot\Browsershot::html($html)
        ->setOption('args', ['--disable-web-security', '--allow-file-access-from-files'])
        ->ignoreHttpsErrors()
        ->format('LEGAL')
        ->showBackground()
        ->pdf();

    return response($pdfContent, 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="bulk-screenshots.pdf"');
}
}
