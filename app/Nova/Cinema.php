<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\Date;
use Laravel\Nova\Fields\Select;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class Cinema extends Resource
{
    /**
     * The underlying model resource instance.
     *
     * @var \App\Models\Cinema
     */
    public $resource;

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Cinema::class;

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
    public static $title = 'folio';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'folio',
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
            Text::make('Folio', 'folio')
                ->sortable()
                ->rules('required', 'max:15'),

            Date::make('Valido', 'expires_at')
                ->rules('required'),

            Select::make('Tipo de cine', 'type')->options([
                'cinepolis' => 'Cinepolis',
                'cinemex' => 'Cinemex',
            ])
                ->rules('required')
                ->hideFromIndex(),

            Boolean::make('Disponible', function () {
                return $this->user_id ? false : true;
            }),
        ];
    }
}
