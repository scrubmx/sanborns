<?php

namespace App\Nova;

use App\Nova\Fields\Computed;
use App\Nova\Fields\Imgix;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Place;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;

class Experience extends Resource
{
    /**
     * The underlying model resource instance.
     *
     * @var \App\Models\Experience
     */
    public $resource;

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Experience::class;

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
            Text::make('Título', 'title')
                ->sortable()
                ->rules('required', 'max:255'),

            DateTime::make('Published At')
                ->rules('required')
                ->onlyOnForms(),

            DateTime::make('Valid To')
                ->rules('required')
                ->hideFromIndex(),

            Number::make('Stock')
                ->min(0)
                ->max(100),

            Select::make('Category')->options([
                'plus' => 'Plus',
                'tradicional' => 'Tradicional',
            ])
                ->rules('required')
                ->hideFromIndex(),

            Place::make('Location', 'location')
                ->sortable()
                ->rules('required')
                ->hideFromIndex(),

            Trix::make('Content', 'content')
                ->rules('required')
                ->hideFromIndex(),

            Trix::make('Legal')
                ->rules('required')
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
