<?php

namespace App\Services\Reports;

use App\Models\Volunteer;
use Barryvdh\DomPDF\Facade\Pdf;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Writer\PngWriter;
use Illuminate\Support\Facades\Storage;

/**
 * One volunteer's detail sheet as PDF. dompdf cannot load protected URLs, so the QR code and
 * photo are embedded directly in the document.
 */
class VolunteerPdf
{
    public function forVolunteer(Volunteer $volunteer): string
    {
        $volunteer->loadMissing('attendances');

        return Pdf::loadView('admin.pdf.volunteer', [
            'volunteer' => $volunteer,
            'qr' => $this->qrDataUri($volunteer),
            'photo' => $this->photoDataUri($volunteer),
            'totalHours' => $volunteer->totalHours(),
            'generatedAt' => now(),
        ])->output();
    }

    private function qrDataUri(Volunteer $volunteer): string
    {
        return Builder::create()
            ->writer(new PngWriter)
            ->data($volunteer->registration_id)
            ->size(200)
            ->margin(8)
            ->build()
            ->getDataUri();
    }

    private function photoDataUri(Volunteer $volunteer): ?string
    {
        $disk = Storage::disk('local');

        if (blank($volunteer->photo) || ! $disk->exists($volunteer->photo)) {
            return null;
        }

        return 'data:'.$disk->mimeType($volunteer->photo).';base64,'.base64_encode($disk->get($volunteer->photo));
    }
}
