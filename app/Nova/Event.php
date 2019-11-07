<?php

namespace App\Nova;

use App\Nova\Fields\Computed;
use App\Nova\Fields\Imgix;
use Illuminate\Http\Request;
use Laravel\Nova\Fields\BelongsTo;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\HasMany;
use Laravel\Nova\Fields\Place;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Fields\Trix;
use Laravel\Nova\Http\Requests\NovaRequest;

class Event extends Resource
{
    /**
     * The underlying model resource instance.
     *
     * @var \App\Models\Event
     */
    public $resource;

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Event::class;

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
            Text::make('Title')
                ->sortable()
                ->rules('required', 'max:255'),

            DateTime::make('Published At')
                ->onlyOnIndex(),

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
