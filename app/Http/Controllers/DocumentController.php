<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use thiagoalessio\TesseractOCR\TesseractOCR;
use Smalot\PdfParser\Parser as PdfParser;

class DocumentController extends Controller
{
    public function index()
    {
        return view('document.upload');
    }

    public function extractText(Request $request)
    {
        $request->validate([
            'document' => 'required|file|mimes:pdf,png,jpg,jpeg|max:10240',
        ]);

        try {
            $file = $request->file('document');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . $file->getClientOriginalName();

            $path = $file->storeAs('uploads', $filename, 'public');
            $fullPath = storage_path('app/public/' . $path);

            $extractedText = '';

            if ($extension === 'pdf') {
                $extractedText = $this->extractTextFromPDF($fullPath);
            } else {
                $extractedText = $this->extractTextFromImage($fullPath);
            }

            session(['extracted_text' => $extractedText]);
            session(['original_filename' => $file->getClientOriginalName()]);

            return view('document.extracted', [
                'text' => $extractedText,
                'filename' => $file->getClientOriginalName(),
                'fileType' => $extension
            ]);

        } catch (\Exception $e) {
            Log::error('Text extraction error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to extract text: ' . $e->getMessage()]);
        }
    }

    private function extractTextFromPDF($filePath)
    {
        $parser = new PdfParser();
        $pdf = $parser->parseFile($filePath);
        $text = $pdf->getText();
        return $text;
    }

    private function extractTextFromImage($filePath)
    {
         $ocr = new TesseractOCR($filePath);
    $ocr->executable('C:\\Program Files\\Tesseract-OCR\\tesseract.exe');
    $ocr->lang('eng');

    return $ocr->run();
    }

    public function parseInvoices(Request $request)
    {
        $text = $request->input('text', session('extracted_text', ''));

        if (empty($text)) {
            return back()->withErrors(['error' => 'No text available to parse.']);
        }

        try {
            $invoices = $this->extractInvoicesUsingRegex($text);

            return view('document.invoices', [
                'invoices' => $invoices,
                'invoicesJson' => json_encode($invoices, JSON_PRETTY_PRINT),
                'originalText' => $text
            ]);

        } catch (\Exception $e) {
            Log::error('Invoice parsing error: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to parse invoices: ' . $e->getMessage()]);
        }
    }

    private function extractInvoicesUsingRegex($text)
    {
        $invoices = [];

        $invoicePattern = '/INV_\d+_[A-Z]{2}/';
        preg_match_all($invoicePattern, $text, $invoiceMatches, PREG_OFFSET_CAPTURE);

        for ($i = 0; $i < count($invoiceMatches[0]); $i++) {
            $startPos = $invoiceMatches[0][$i][1];
            $endPos = isset($invoiceMatches[0][$i + 1])
                ? $invoiceMatches[0][$i + 1][1]
                : strlen($text);

            $invoiceBlock = substr($text, $startPos, $endPos - $startPos);
            $invoice = $this->parseInvoiceBlock($invoiceBlock);

            if ($invoice) {
                $invoices[] = $invoice;
            }
        }

        return $invoices;
    }

    private function parseInvoiceBlock($block)
{
    $invoice = [
        'invoice_id' => null,
        'customer_email' => null,
        'currency' => null,
        'items' => [],
        'total_amount' => null
    ];

    // Invoice ID
    if (preg_match('/INV_\d+_[A-Z]{2}/', $block, $m)) {
        $invoice['invoice_id'] = $m[0];
    }

    // Email
    if (preg_match('/<([^>]+)>/', $block, $m)) {
        $invoice['customer_email'] = trim($m[1]);
    }

    // Total + Currency
    if (preg_match('/TOTAL AMOUNT:\s*([A-Z]{3})\s*(\d+\.?\d*)/i', $block, $m)) {
        $invoice['currency'] = strtoupper($m[1]);
        $invoice['total_amount'] = floatval($m[2]);
    }

    // Items section
    if (preg_match('/Items:(.*?)(TOTAL AMOUNT)/si', $block, $section)) {

        $itemsText = $section[1];

        preg_match_all(
            '/[+\-*>\d\)\.]*\s*([A-Za-z0-9\s\-\(\)]+?)\s*(?:-|:)\s*[\$£€]?\s*(\d+\.?\d*)/m',
            $itemsText,
            $matches,
            PREG_SET_ORDER
        );

        foreach ($matches as $item) {
            $invoice['items'][] = [
                'description' => trim($item[1]),
                'price' => floatval($item[2]),
            ];
        }
    }

    if ($invoice['invoice_id'] && $invoice['customer_email']) {
        return $invoice;
    }

    return null;
}


    public function downloadJson(Request $request)
    {
        $invoices = json_decode($request->input('invoices'), true);

        $filename = 'invoices_' . date('Y-m-d_His') . '.json';
        $json = json_encode($invoices, JSON_PRETTY_PRINT);

        return response($json)
            ->header('Content-Type', 'application/json')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
