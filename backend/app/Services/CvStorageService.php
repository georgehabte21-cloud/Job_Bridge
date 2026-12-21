<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class CvStorageService
{
    /**
     * Store a CV in private storage.
     *
     * The uploaded file must already have passed validation.
     */
    public function store(UploadedFile $file, int $userId): array
    {
        $originalName = $this->sanitizeOriginalName(
            $file->getClientOriginalName()
        );

        // Never trust the original filename for the stored file.
        $secureFilename = Str::uuid().'.pdf';

        $directory = "cvs/{$userId}";

        $path = Storage::disk('private')->putFileAs(
            $directory,
            $file,
            $secureFilename
        );

        if ($path === false) {
            throw new RuntimeException('Unable to store the CV file.');
        }

        return [
            'cv_path' => $path,
            'cv_original_name' => $originalName,
        ];
    }

    /**
     * Remove a stored CV.
     */
    public function delete(?string $path): bool
    {
        if (! $path) {
            return true;
        }

        return Storage::disk('private')->delete($path);
    }

    /**
     * Clean the original filename before saving it in the database.
     */
    private function sanitizeOriginalName(string $filename): string
    {
        $filename = basename(str_replace('\\', '/', $filename));

        // Remove control characters.
        $filename = preg_replace('/[\x00-\x1F\x7F]/u', '', $filename) ?? '';

        return mb_substr($filename, 0, 255);
    }

    /**
     * Return a private CV download response.
     *
     * Authorization must be checked by the controller before calling this method.
     */
    public function download(string $path, string $originalName)
    {
        $disk = Storage::disk('private');

        if (! $disk->exists($path)) {
            abort(404, 'CV file not found.');
        }

        return $disk->download($path, $originalName, [
            'Content-Type' => 'application/pdf',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
