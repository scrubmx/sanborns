<?php

namespace App\Nova\Fields;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

class Imageable extends Imgix
{
    /**
     * The name of the disk the file uses by default.
     *
     * @var string
     */
    public $disk = 'images';

    /**
     * Indicates if the underlying field is prunable.
     *
     * @var bool
     */
    public $prunable = true;

    /**
     * Create a new field.
     *
     * @override \Laravel\Nova\Fields\File
     *
     * @param  string  $name
     * @param  string|null  $attribute
     * @param  string|null  $disk
     * @param  callable|null  $storageCallback
     * @return void
     */
    public function __construct($name, $attribute = 'file_path', $disk = 'images', $storageCallback = null)
    {
        parent::__construct($name, $attribute, $disk, $storageCallback);

        $this->store(function (Request $request, $model) {
            return $this->resolveStoreColumns(
                $request->file('file_path'),
                $request->input('imageable_type')
            );
        });
    }

    /**
     * @param  \Illuminate\Http\UploadedFile  $file
     * @param  string  $morphType
     * @return array
     */
    protected function resolveStoreColumns(UploadedFile $file, string $morphType)
    {
        return [
            'file_path' => $file->store("$this->storagePath/$morphType", $this->disk),
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
        ];
    }
}
