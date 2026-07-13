<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class PdfToolController extends Controller
{
    /**
     * Convert PDF to Word (DOCX) using ConvertAPI
     */
    public function pdfToWord(Request $request)
    {
        $request->validate([
            'pdf' => 'required|file|mimes:pdf|max:10240', // Max 10MB
        ]);

        try {
            $apiSecret = env('CONVERTAPI_SECRET');
            
            if (empty($apiSecret)) {
                return response()->json([
                    'success' => false,
                    'error' => 'ConvertAPI is not configured. Please add CONVERTAPI_SECRET to your .env file.'
                ], 500);
            }
            
            $file = $request->file('pdf');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            
            // Upload to ConvertAPI
            $response = Http::attach(
                'File', 
                file_get_contents($file->getPathname()), 
                $file->getClientOriginalName()
            )->post("https://v2.convertapi.com/convert/pdf/to/docx?Secret={$apiSecret}", [
                'StoreFile' => 'true',
            ]);
            
            if (!$response->successful()) {
                $errorMessage = $response->json()['Message'] ?? 'Conversion failed';
                return response()->json([
                    'success' => false,
                    'error' => 'ConvertAPI Error: ' . $errorMessage
                ], 500);
            }
            
            $result = $response->json();
            
            // Get the converted file URL
            if (!isset($result['Files'][0]['Url'])) {
                return response()->json([
                    'success' => false,
                    'error' => 'No output file received from ConvertAPI'
                ], 500);
            }
            
            $downloadUrl = $result['Files'][0]['Url'];
            
            // Download the converted file
            $convertedContent = Http::get($downloadUrl)->body();
            
            // Save to temporary file
            $tempFile = tempnam(sys_get_temp_dir(), 'docx_');
            file_put_contents($tempFile, $convertedContent);
            
            $filename = $originalName . '-converted.docx';
            
            // Return file for download
            return response()->download($tempFile, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ])->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to convert PDF: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * Convert Word to PDF using ConvertAPI
     */
    public function wordToPdf(Request $request)
    {
        $request->validate([
            'docx' => 'required|file|mimes:docx,doc|max:10240', // Max 10MB
        ]);

        try {
            $apiSecret = env('CONVERTAPI_SECRET');
            
            if (empty($apiSecret)) {
                return response()->json([
                    'success' => false,
                    'error' => 'ConvertAPI is not configured. Please add CONVERTAPI_SECRET to your .env file.'
                ], 500);
            }
            
            $file = $request->file('docx');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            
            // Upload to ConvertAPI
            $response = Http::attach(
                'File', 
                file_get_contents($file->getPathname()), 
                $file->getClientOriginalName()
            )->post("https://v2.convertapi.com/convert/docx/to/pdf?Secret={$apiSecret}", [
                'StoreFile' => 'true',
            ]);
            
            if (!$response->successful()) {
                $errorMessage = $response->json()['Message'] ?? 'Conversion failed';
                return response()->json([
                    'success' => false,
                    'error' => 'ConvertAPI Error: ' . $errorMessage
                ], 500);
            }
            
            $result = $response->json();
            
            // Get the converted file URL
            if (!isset($result['Files'][0]['Url'])) {
                return response()->json([
                    'success' => false,
                    'error' => 'No output file received from ConvertAPI'
                ], 500);
            }
            
            $downloadUrl = $result['Files'][0]['Url'];
            
            // Download the converted file
            $convertedContent = Http::get($downloadUrl)->body();
            
            // Save to temporary file
            $tempFile = tempnam(sys_get_temp_dir(), 'pdf_');
            file_put_contents($tempFile, $convertedContent);
            
            $filename = $originalName . '.pdf';
            
            // Return file for download
            return response()->download($tempFile, $filename, [
                'Content-Type' => 'application/pdf',
            ])->deleteFileAfterSend(true);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => 'Failed to convert Word: ' . $e->getMessage()
            ], 500);
        }
    }
}
