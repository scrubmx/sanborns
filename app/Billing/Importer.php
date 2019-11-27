<?php

namespace App\Billing;

use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\File\File;;

class Importer
{
    /**
     * @param  \Illuminate\Http\UploadedFile|string  $file
     * @param  string|null  $disk
     * @return \Illuminate\Support\Collection
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function import($file, ?string $disk = null) : string
    {
        $path = $file instanceof File ? $file->getRealPath() : $file;

        if ($this->isNotDisk($disk)) {
            if ($this->isNotFile($path)) {
                throw new FileNotFoundException("File does not exist at path {$path}");
            }

            return file_get_contents($path);
        }

        return Storage::disk($disk)->get($path);
    }

    /**
     * Determine if the given path is a file.
     *
     * @param  string  $file
     * @return bool
     */
    public function isFile($file)
    {
        return is_file($file) && file_exists($file);
    }

    /**
     * Determine if the given path is not a file.
     *
     * @param  string  $file
     * @return bool
     */
    public function isNotFile($file)
    {
        return ! $this->isFile($file);
    }

    /**
     * Determine if the given disk is not null or non empty string.
     *
     * @param  string|null  $disk
     * @return bool
     */
    public function isDisk(?string $disk)
    {
        return ! is_null($disk) && trim($disk) !== '';
    }

    /**
     * Determine if the given disk is null or empty string.
     *
     * @param  string|null  $disk
     * @return bool
     */
    public function isNotDisk(?string $disk)
    {
        return ! $this->isDisk($disk);
    }
}
