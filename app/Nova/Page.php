<?php

namespace App\Nova;

use Illuminate\Http\Request;
use App\Nova\Fields\Computed;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\{ Text, DateTime, Trix };

class Page extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = 'App\\Models\Page';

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

            Text::make('Subtítulo', 'subtitle')
                ->sortable()
                ->hideFromIndex(),

            Computed::make('Publicado', function () {
                return $this->exists ? $this->published_at->format('F d, Y') : '—';
            }),

            DateTime::make('Publicado', 'published_at')
                ->rules('required')
                ->onlyOnForms(),

            Trix::make('Contenido', 'content')
                ->rules('required')
                ->hideFromIndex(),
        ];
    }
}
