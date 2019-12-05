<?php

namespace App\Billing;

use Illuminate\Support\Collection;

abstract class Sanborns
{
    const CHAR_BLANK = '';
    const CHAR_SPACE = ' ';
    const CHAR_EOL = PHP_EOL;

    /**
     * @var \App\Billing\Importer
     */
    protected $importer;

    /**
     * Reconciliation constructor.
     *
     * @param \App\Billing\Importer $importer
     */
    public function __construct(Importer $importer)
    {
        $this->importer = $importer;
    }

    /**
     * Import and decode the provided file or uploaded file instance.
     *
     * @param  \Illuminate\Http\UploadedFile|string  $file
     * @param  string|null  $disk
     * @return \Illuminate\Support\Collection
     * @throws \Illuminate\Contracts\Filesystem\FileNotFoundException
     */
    public function import($file, ?string $disk = null) : Collection
    {
        $fileContents = $this->importer->import($file, $disk);

        return $this->decode($fileContents);
    }

    /**
     * Decode a the entire reconciliation file.
     *
     * @param  string  $encoded
     * @return \Illuminate\Support\Collection[\App\Models\Charge]
     */
    abstract public function decode(string $encoded) : Collection;
}
