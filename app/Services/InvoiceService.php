<?php

namespace App\Services;

use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
class InvoiceService
{
    public function generateAndSaveInvoice($order, string $locale = 'en', $view_name = "" , $user = null)
    {
        $url = url('invoice/' . $order->id);
        
        $qrCode = QrCode::format('svg')->size(300)->generate($url);

        $qrSvg = 'data:image/svg+xml;base64,' . base64_encode($qrCode);

        $logo = asset('storage/logo.png') ?? null;

        $html = View::make( $view_name , [
            'order' => $order,
            'qrSvg' => $qrSvg,
            'logo' => $logo,
            'locale' => $locale,
            "user" => $user ?? null
        ])->render();

        // Configure mPDF
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'orientation' => 'P',
            'default_font' => 'dejavusans', // Important for Arabic support
            'directionality' => $locale === 'ar' ? 'rtl' : 'ltr',
            'default_font_size' => 12,
        ]);

        $mpdf->WriteHTML($html);

        $pdfOutput = $mpdf->Output('', 'S');

        if(!$user)
        {
            $user = auth()->user();
        }
     
        $invoice_collection_name =  "invoice.".$order->id;

        $media = $order->addMediaFromString($pdfOutput)
            ->usingFileName("invoice_{$order->id}.pdf")
            ->toMediaCollection($invoice_collection_name);

        return $media->getFullUrl();
    }
}