<?php

namespace App\Nova;

use Illuminate\Http\Request;
use App\Nova\Fields\{ Computed, Imgix };
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\{ Text, Date, Trix, BelongsTo, HasMany, Place };

class Event extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Event::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'id';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'id',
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
            Text::make('Título', 'title')
                ->sortable()
                ->rules('required', 'max:255'),

            Computed::make('Publicado', function () {
                return $this->exists ? $this->published_at->format('F d, Y') : '—';
            })->onlyOnIndex(),

            Date::make('Valido hasta:', 'valid_to')
                ->rules('required')
                ->hideFromIndex(),

            Place::make('Ciudad', 'city')
                ->sortable()
                ->rules('required')
                ->hideFromIndex(),

            Place::make('Lugar', 'venue')
                ->sortable()
                ->rules('required')
                ->hideFromIndex(),

            Place::make('Dirección', 'address')
                ->sortable()
                ->hideFromIndex(),

            BelongsTo::make('Categoría', 'category', EventCategory::class)
                ->sortable()
                ->hideFromIndex(),

            Trix::make('Contenido', 'content')
                ->rules('required')
                ->hideFromIndex(),

            Trix::make('Legales', 'legal')
                ->rules('required')
                ->hideFromIndex(),

            Imgix::make('Imagen', 'index_image')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),

            Imgix::make('Imagen interna', 'single_image')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),

            HasMany::make('Tickets'),
        ];
    }
}
