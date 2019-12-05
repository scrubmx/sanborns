<?php

namespace NovaComponents\Billing;

use Illuminate\Http\File;
use Illuminate\Support\Collection;

class Csv
{
    /**
     * @param  \Illuminate\Http\UploadedFile|string  $file
     * @return \Illuminate\Support\Collection
     */
    public function decode($file)
    {
        $path = $file instanceof File ? $file->getRealPath() : $file;

        $csv = array_map('str_getcsv', file($path, FILE_IGNORE_NEW_LINES));

        $headers = array_shift($csv);

        // Combine header with each row
        array_walk($csv, function(&$row) use ($csv, $headers) {
            $row = array_combine($headers, $row);
        });

        return new Collection($csv);
    }
}
