<?php

namespace App\Nova;

use Illuminate\Http\Request;
use App\Nova\Fields\Computed;
use Laravel\Nova\Fields\{ Text, Boolean };
use Laravel\Nova\Http\Requests\NovaRequest;

class Email extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = 'App\\Models\UserEmail';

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
    public static $title = 'subject';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'subject',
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

            Boolean::make('Estatus', function () {
                switch ($this->sent_at) {
                    case 'sent':
                        return true;
                    default:
                        return false;
                }
            }),

            Text::make('Asunto', 'subject')->sortable(),

            Computed::make('Enviado', function () {
                return $this->exists ? $this->sent_at->format('F d, Y') : '—';
            }),

            Computed::make('Leído', function () {
                return $this->exists ? $this->opened_at->format('F d, Y') : '—';
            }),

            Text::make('Ubicación', 'location')
                ->sortable()
                ->hideFromIndex(),
        ];
    }
}
