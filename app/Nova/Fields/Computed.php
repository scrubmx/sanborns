<?php

namespace App\Nova\Fields;

use Closure;
use Laravel\Nova\Fields\Text;

class Computed extends Text
{
    /**
     * Create a new field.
     *
     * @override \Laravel\Nova\Fields\Text
     *
     * @param  string  $name
     * @param  callable  $function
     * @param  mixed|null  $resolveCallback
     * @return void
     */
    public function __construct($name, callable $function, $resolveCallback = null)
    {
        parent::__construct($name, Closure::fromCallable($function), $resolveCallback);
    }
}
