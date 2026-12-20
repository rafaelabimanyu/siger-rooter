<?php

namespace App\Support;

class WhatsAppBuilder
{
    public function message(?string $serviceName = null, ?string $areaName = null, ?string $contextNote = null): string
    {
        $parts = ['Halo Siger Rooter'];

        if ($areaName !== null && $areaName !== '') {
            $parts[] = 'saya di '.$areaName;
        }

        $greeting = implode(', ', $parts).'.';

        $details = [];

        if ($serviceName !== null && $serviceName !== '') {
            $details[] = 'Kendala: '.$serviceName.'.';
        } else {
            $details[] = 'Saya butuh konsultasi penanganan saluran mampet.';
        }

        if ($contextNote !== null && $contextNote !== '') {
            $details[] = 'Catatan: '.trim($contextNote).'.';
        }

        $details[] = 'Mohon info langkah penanganan dan estimasi.';

        return $greeting.' '.implode(' ', $details);
    }

    public function url(?string $serviceName = null, ?string $areaName = null, ?string $contextNote = null): string
    {
        $base = rtrim((string) config('siger.contact.whatsapp_url'), '/');

        return $base.'?text='.rawurlencode($this->message($serviceName, $areaName, $contextNote));
    }
}
