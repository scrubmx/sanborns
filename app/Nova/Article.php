<?php

namespace App\Nova;

use Illuminate\Http\Request;
use App\Nova\Fields\{ Computed, Imgix };
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\{ Text, DateTime, BelongsTo, Trix, Textarea };

class Article extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Article::class;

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

            BelongsTo::make('Autor', 'author', Author::class)
                ->sortable()
                ->searchable()
                ->hideFromIndex(),

            BelongsTo::make('Categoría', 'category', ArticleCategory::class)
                ->sortable()
                ->hideFromIndex(),

            Trix::make('Contenido', 'body')
                ->rules('required')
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
