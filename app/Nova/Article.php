<?php

namespace App\Nova;

use App\Nova\Fields\Imgix;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;

class Article extends Resource
{
    /**
     * The underlying model resource instance.
     *
     * @var \App\Models\Article
     */
    public $resource;

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Article::class;

    /**
     * The logical group associated with the resource.
     *
     * @var string
     */
    public static $group = self::GROUP_MAGAZINE;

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

            Text::make('Publicado', function () {
                return $this->exists ? $this->published_at->format('F d, Y') : '—';
            }),

            DateTime::make('Publicado', 'published_at')
                ->rules('required')
                ->onlyOnForms(),

            BelongsTo::make('Author', 'author', ArticleAuthor::class)
                ->sortable()
                ->hideFromIndex(),

            BelongsTo::make('Category', 'category', ArticleCategory::class)
                ->sortable()
                ->hideFromIndex(),

            Trix::make('Body', 'body')
                ->rules('required')
                ->hideFromIndex(),

            Textarea::make('Excerpt')
                ->sortable()
                ->hideFromIndex(),

            Imgix::make('Imagen Index', 'index_image')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),

            Imgix::make('Imagen Single', 'single_image')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),
        ];
    }
}
