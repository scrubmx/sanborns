<?php

namespace App\Nova;

use App\Nova\Fields\Imgix;
use Illuminate\Http\Request;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\{ ID, Text, Textarea };

class Cover extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = 'App\\Models\Cover';

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'position';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'position',
    ];

    /**
     * Get the fields displayed by the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function fields(Request $request)
    {
        return [
            ID::make('Posicion', 'position')
                ->sortable()
                ->exceptOnForms(),

            Text::make('Titulo', 'title')
                ->sortable(),

            Text::make('Url / Link', 'url')
                ->sortable()
                ->hideFromIndex(),

            Textarea::make('Descripción', 'excerpt')
                ->sortable()
                ->hideFromIndex(),

            Imgix::make('Imagen', 'featured_image')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),

            Imgix::make('Imagen interna', 'small_image')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),
        ];
    }
}
