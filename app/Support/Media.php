<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

class Media
{
    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        $segments = preg_split('#[/\\\\]+#', trim($path, "/\\")) ?: [];

        $encoded = implode('/', array_map(
            static fn (string $segment): string => rawurlencode($segment),
            $segments
        ));

        return Storage::disk('public')->url($encoded);
    }
}
