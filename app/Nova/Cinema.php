<?php

namespace App\Nova;

use Illuminate\Http\Request;
use App\Nova\Fields\Computed;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\{ Text, DateTime, Select, Boolean };

class Cinema extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Cinema::class;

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
