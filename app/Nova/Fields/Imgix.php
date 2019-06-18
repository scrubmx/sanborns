<?php

namespace App\Nova\Fields;

use Laravel\Nova\Fields\File;

class Imgix extends File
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
     * Indicates if the element should be shown on the index view.
     *
     * @var bool
     */
    public $showOnIndex = true;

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
    public function __construct($name, $attribute = null, $disk = 'images', $storageCallback = null)
    {
        parent::__construct($name, $attribute, $disk, $storageCallback);

        $this->preview(function () {
            return $this->thumbnailUrl();
        })->thumbnail(function () {
            return $this->imgixUrl();
        });
    }

    /**
     * Resolve the imgix URL for the field.
     *
     * @link https://docs.imgix.com/apis/url
     *
     * @return string|null
     */
    public function imgixUrl() : ?string
    {
        return $this->value ? config('services.imgix.domain')."/{$this->value}" : null;
    }

    /**
     * Resolve the imgix URL for the field.
     *
     * @return string|null
     */
    public function thumbnailUrl() : ?string
    {
        if (! $this->value) {
            return null;
        }

        return $this->imgixUrl().'?'.http_build_query([
            'w' => 32,
            'h' => 32,
            'fit' => 'crop',
            'crop' => 'faces',
        ]);
    }
}
