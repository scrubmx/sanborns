<?php

namespace App\Nova;

use Illuminate\Http\Request;
use App\Nova\Fields\{ Computed, Imgix };
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\{DateTime, Text, Date, Trix, Textarea, Select, HasMany};

class Contest extends Resource
{
    /**
     * The underlying model resource instance.
     *
     * @var \App\Models\Contest
     */
    public $resource;

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Contest::class;

    /**
     * The logical group associated with the resource.
     *
     * @var string
     */
    public static $group = self::GROUP_REWARDS;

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
            Text::make('Title')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Subtitle')
                ->sortable()
                ->rules('max:255')
                ->hideFromIndex(),

            DateTime::make('Published At')
                ->exceptOnForms(),

            Date::make('Valid To')
                ->rules('required')
                ->hideFromIndex(),

            Text::make('Web')
                ->sortable()
                ->hideFromIndex(),

            Trix::make('Content', 'content')
                ->rules('required')
                ->hideFromIndex(),

            Trix::make('Legal', 'legal')
                ->rules('required')
                ->hideFromIndex(),

            Textarea::make('Excerpt', 'excerpt')
                ->sortable()
                ->hideFromIndex(),

            Select::make('Category')->options([
                'plus' => 'Plus',
                'tradicional' => 'Tradicional',
            ])
                ->rules('required')
                ->hideFromIndex(),

            Imgix::make('Imagen Index', 'index_image')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),

            Imgix::make('Imagen Single', 'single_image')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),

            HasMany::make('Questions'),
        ];
    }
}
