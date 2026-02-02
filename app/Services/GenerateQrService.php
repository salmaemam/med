<?php

namespace App\Services;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class GenerateQrService
{
   
   public function generateQr($user)
    {
        $url = "http://backend.linate.moltaqadev.com/user/{$user->id}";

        // Generate PNG QR (easier for browsers)
        $qrCode = QrCode::format('png')->size(300)->generate($url);

        // Save to media library
        $media = $user->addMediaFromString($qrCode)
            ->usingFileName("qr-{$user->id}.png")
            ->toMediaCollection("user_qr");

        return $media->getFullUrl();
    }
  
}