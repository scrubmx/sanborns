<?php

namespace App\Nova;

use Illuminate\Http\Request;
use App\Nova\Fields\{ Computed, Imgix };
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\{ Text, DateTime, BelongsTo, Trix, Textarea, Place, Boolean };

class Benefit extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Benefit::class;

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'title';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'title',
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
            }),

            DateTime::make('Publicado', 'published_at')
                ->rules('required')
                ->onlyOnForms(),

            DateTime::make('Valido desde:', 'valid_from')
                ->rules('required')
                ->hideFromIndex(),

            DateTime::make('Valido hasta:', 'valid_to')
                ->rules('required')
                ->hideFromIndex(),

            Place::make('Ciudad', 'cities')
                ->sortable()
                ->rules('required')
                ->hideFromIndex(),

            Text::make('Descuento', 'discount')
                ->sortable()
                ->rules('max:255')
                ->hideFromIndex(),

             Boolean::make('Destacado', 'featured')
                ->sortable()
                ->hideFromIndex(),

            Text::make('Sitio web', 'web')
                ->sortable()
                ->hideFromIndex(),

            BelongsTo::make('Aliado', 'alliance', Alliance::class)
                ->sortable()
                ->hideFromIndex(),

            BelongsTo::make('Categoría', 'category', BenefitCategory::class)
                ->sortable()
                ->hideFromIndex(),

            Trix::make('Contenido', 'content')
                ->rules('required')
                ->hideFromIndex(),

            Trix::make('Legales', 'legal')
                ->rules('required')
                ->hideFromIndex(),

            Textarea::make('Detalles', 'description')
                ->sortable()
                ->hideFromIndex(),

            Textarea::make('Extracto', 'excerpt')
                ->sortable()
                ->hideFromIndex(),

            Imgix::make('Imagen', 'index_image')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),

            Imgix::make('Imagen interna', 'single_image')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),
        ];
    }
}
