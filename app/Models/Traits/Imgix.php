<?php

namespace App\Models\Traits;

trait Imgix
{
    /**
     * @link http://imgix.com/docs
     *
     * @param  string|null  $path
     * @param  int|null  $width
     * @param  int|null  $height
     * @return string
     */
    public function imgix($path, ?int $width, ?int $height = null) : string
    {
        if (! $path) {
            return $this->placeholder($width, $height);
        }

        $domain = config('services.imgix.domain');

        if (is_null($height)) {
            return "$domain/{$path}?w={$width}&fit=crop&crop=faces";
        }

        return "$domain/{$path}?w={$width}&h={$height}&fit=crop&crop=faces&auto=compress";
    }

    /**
     * Placeholder random image
     *
     * @param  int  $width
     * @param  int|null  $height
     * @return string
     */
    protected function placeholder(int $width, ?int $height = null) : string
    {
        return "https://via.placeholder.com/{$width}x{$height}?text=".config('app.name');
    }
}
