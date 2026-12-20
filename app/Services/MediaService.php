<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaService
{
    public function diskName(): string
    {
        return config('tangani.media_disk', 'public');
    }

    public function storeImage(UploadedFile $file, string $directory): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = Str::uuid()->toString() . '.' . $extension;
        $path = trim($directory, '/') . '/' . $filename;

        Storage::disk($this->diskName())->putFileAs(
            trim($directory, '/'),
            $file,
            $filename,
            ['visibility' => 'public']
        );

        return $path;
    }

    public function delete(?string $path): void
    {
        if (! $path || Str::startsWith($path, ['http://', 'https://'])) {
            return;
        }

        $disk = Storage::disk($this->diskName());
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
