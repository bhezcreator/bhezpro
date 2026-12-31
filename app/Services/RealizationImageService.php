<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class RealizationImageService
{
    private const MAX_WIDTH = 1600;

    private const QUALITY = 80;

    /**
     * Redimensionne, convertit en WebP et enregistre l'image.
     * Retourne le chemin relatif au disque "public".
     */
    public function store(string $sourcePath, int $realizationId): string
    {
        $encoded = ImageManager::usingDriver(Driver::class)
            ->decodePath($sourcePath)
            ->orient()
            ->scaleDown(width: self::MAX_WIDTH)
            ->encode(new WebpEncoder(quality: self::QUALITY));

        $path = "realizations/{$realizationId}/".Str::uuid().'.webp';

        Storage::disk('public')->put($path, (string) $encoded);

        return $path;
    }

    public function delete(array $paths): void
    {
        Storage::disk('public')->delete($paths);
    }
}