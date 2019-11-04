<?php

namespace App\Nova;

use Illuminate\Http\Request;
use App\Nova\Fields\Computed;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\{ Text, DateTime, Select, Boolean };

class Ticket extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Ticket::class;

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
            Text::make('Folio', 'folio')
                ->sortable()
                ->rules('required', 'max:15'),

            Computed::make('Valido', function () {
                return $this->exists ? $this->valid_to->format('F d, Y') : '—';
            }),

            DateTime::make('Valido', 'valid_to')
                ->rules('required')
                ->onlyOnForms(),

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
        ];
    }
}
