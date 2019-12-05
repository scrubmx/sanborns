<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class EventTicket extends Resource
{
    /**
     * The underlying model resource instance.
     *
     * @var \App\Models\EventTicket
     */
    public $resource;

    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\EventTicket::class;

    /**
     * The logical group associated with the resource.
     *
     * @var string
     */
    public static $group = self::GROUP_REWARDS;

    /**
     * Indicates if the resource should be displayed in the sidebar.
     *
     * @var bool
     */
    public static $displayInNavigation = false;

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
            Text::make('Folio')
                ->sortable()
                ->rules('required', 'max:15'),

            Text::make('Precio', 'price')
                ->sortable()
                ->hideFromIndex(),

            Text::make('Acceso', 'access')
                ->sortable()
                ->hideFromIndex(),

            Text::make('Zona', 'zone')
                ->sortable()
                ->hideFromIndex(),

            Text::make('Fila', 'row')
                ->sortable()
                ->hideFromIndex(),

            Text::make('Asiento', 'seat')
                ->sortable()
                ->hideFromIndex(),

            DateTime::make('Expires At')
                ->rules('required'),
        ];
    }
}
