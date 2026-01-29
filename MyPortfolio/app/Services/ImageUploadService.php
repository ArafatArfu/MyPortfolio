<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageUploadService
{
    /**
     * The disk to use for storage.
     */
    protected string $disk = 'public';

    /**
     * The maximum width for image resizing.
     */
    protected int $maxWidth = 800;

    /**
     * The maximum height for image resizing.
     */
    protected int $maxHeight = 800;

    /**
     * Upload and resize an image.
     */
    public function upload(UploadedFile $file, string $path = 'uploads'): ?string
    {
        if (!$file->isValid()) {
            return null;
        }

        // Generate unique filename
        $filename = $this->generateFilename($file);

        // Create directory if it doesn't exist
        $fullPath = $path . '/' . $filename;
        $directory = dirname($fullPath);

        if (!Storage::disk($this->disk)->exists($directory)) {
            Storage::disk($this->disk)->makeDirectory($directory);
        }

        // Store the file
        $file->storeAs($path, $filename, $this->disk);

        return $filename;
    }

    /**
     * Upload a profile image with specific sizing.
     */
    public function uploadProfileImage(UploadedFile $file): ?string
    {
        return $this->upload($file, 'profiles');
    }

    /**
     * Upload a project image.
     */
    public function uploadProjectImage(UploadedFile $file): ?string
    {
        return $this->upload($file, 'projects');
    }

    /**
     * Delete an image.
     */
    public function delete(string $filename, string $path = 'uploads'): bool
    {
        if (empty($filename)) {
            return false;
        }

        $filePath = $path . '/' . $filename;

        if (Storage::disk($this->disk)->exists($filePath)) {
            return Storage::disk($this->disk)->delete($filePath);
        }

        return false;
    }

    /**
     * Get the full URL to an image.
     */
    public function getUrl(string $filename, string $path = 'uploads'): ?string
    {
        if (empty($filename)) {
            return null;
        }

        return asset('storage/' . $path . '/' . $filename);
    }

    /**
     * Generate a unique filename.
     */
    protected function generateFilename(UploadedFile $file): string
    {
        $extension = $file->getClientOriginalExtension() ?? 'jpg';
        $slug = Str::random(20);

        return $slug . '.' . $extension;
    }

    /**
     * Set the disk for storage.
     */
    public function setDisk(string $disk): self
    {
        $this->disk = $disk;
        return $this;
    }

    /**
     * Set maximum dimensions for resizing.
     */
    public function setMaxDimensions(int $width, int $height): self
    {
        $this->maxWidth = $width;
        $this->maxHeight = $height;
        return $this;
    }
}
