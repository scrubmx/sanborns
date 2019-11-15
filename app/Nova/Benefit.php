<?php

namespace App\Nova;

use App\Nova\Fields\Imgix;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Place;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Textarea;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;

class Benefit extends Resource
{
    /**
     * The underlying model resource instance.
     *
     * @var \App\Models\Benefit
     */
    public $resource;

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Benefit::class;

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
                ->rules('required', 'max:191'),

            Place::make('Cities')
                ->sortable()
                ->rules('required')
                ->hideFromIndex(),

            Text::make('Discount')
                ->sortable()
                ->rules('max:191')
                ->hideFromIndex(),

            Boolean::make('Featured')
                ->sortable()
                ->hideFromIndex(),

            Select::make('Type')->options([
                'Plus' => 'Plus',
                'Tradicional' => 'Tradicional',
            ]),

            Text::make('Web')
                ->sortable()
                ->hideFromIndex(),

            BelongsTo::make('Aliado', 'alliance', Alliance::class)
                ->sortable()
                ->hideFromIndex(),

            Trix::make('Content')
                ->rules('required')
                ->hideFromIndex(),

            Textarea::make('Excerpt')
                ->hideFromIndex(),

            Trix::make('Legal', 'legal')
                ->rules('required')
                ->hideFromIndex(),

            DateTime::make('Published At')
                ->rules('required')
                ->onlyOnForms(),

            DateTime::make('Expires At')
                ->rules('required')
                ->hideFromIndex(),

            Imgix::make('Image Small', 'image_show')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),

            Imgix::make('Image Large', 'image_index')
                ->rules('image', 'mimes:jpg,jpeg,png', 'nullable')
                ->hideFromIndex(),
        ];
    }
}
