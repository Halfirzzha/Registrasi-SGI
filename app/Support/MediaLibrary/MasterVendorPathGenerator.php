<?php

declare(strict_types=1);

namespace App\Support\MediaLibrary;

use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\MediaLibrary\Support\PathGenerator\PathGenerator;

class MasterVendorPathGenerator implements PathGenerator
{
    public function getPath(Media $media): string
    {
        return $this->basePath($media).'/';
    }

    public function getPathForConversions(Media $media): string
    {
        return $this->basePath($media).'/conversions/';
    }

    public function getPathForResponsiveImages(Media $media): string
    {
        return $this->basePath($media).'/responsive-images/';
    }

    private function basePath(Media $media): string
    {
        $collection = (string) $media->collection_name;
        $datePath = $media->created_at?->format('Y/m/d') ?? now()->format('Y/m/d');

        return 'backoffice/master-vendors/'.$this->collectionDirectory($collection).'/'.$datePath;
    }

    private function collectionDirectory(string $collection): string
    {
        return match ($collection) {
            'identity-legal-npwp' => 'identity-legal/npwp',
            'identity-legal-ktp' => 'identity-legal/ktp',
            'identity-legal-siup' => 'identity-legal/siup',
            'identity-legal-nib' => 'identity-legal/nib',
            'identity-legal-akta' => 'identity-legal/akta',
            'identity-legal-skt-djp' => 'identity-legal/skt-djp',
            'identity-legal-sp-non-pkp' => 'identity-legal/surat-pernyataan/non-pkp',
            'identity-legal-sp-domisili' => 'identity-legal/surat-pernyataan/domisili',
            'identity-legal-sp-bank-account' => 'identity-legal/surat-pernyataan/bank-account',
            'identity-legal-legal-document-files' => 'identity-legal/lampiran-legal',
            'identity-legal-additional-documents' => 'identity-legal/lampiran-legal/additional',
            'identity-legal-skb' => 'tax/skb',
            default => 'media/'.trim(str_replace('_', '-', $collection), '/'),
        };
    }
}

