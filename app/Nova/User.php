<?php

namespace App\Nova;

use Illuminate\Http\Request;
use App\Nova\Fields\Computed;
use Laravel\Nova\Fields\{ Text, ID, Gravatar, HasMany };

class User extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = 'App\\Models\User';

    /**
     * The single value that should be used to represent the resource when being displayed.
     *
     * @var string
     */
    public static $title = 'name';

    /**
     * The columns that should be searched.
     *
     * @var array
     */
    public static $search = [
        'name', 'email', 'phone',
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
            ID::make('Id Sanborns', 'sanborns_id')
                ->sortable()
                ->onlyOnDetail(),

            Gravatar::make()
                ->onlyOnIndex(),

            Text::make('Nombre', 'name')
                ->sortable()
                ->rules('required', 'max:255'),

            Text::make('Email')
                ->sortable()
                ->rules('required', 'email', 'max:254'),

            Text::make('Ubicación', 'location')
                ->sortable()
                ->hideFromIndex(),

            Text::make('Movil', 'phone')
                ->sortable()
                ->onlyOnDetail(),

            Computed::make('Usuario creado', function () {
                return $this->exists ? $this->created_at->format('F d, Y') : '—';
            })->onlyOnDetail(),

            HasMany::make('Emails'),
        ];
    }

    /**
     * Get the cards available for the request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function cards(Request $request)
    {
        return [];
    }

    /**
     * Get the filters available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function filters(Request $request)
    {
        return [];
    }

    /**
     * Get the lenses available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function lenses(Request $request)
    {
        return [];
    }

    /**
     * Get the actions available for the resource.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function actions(Request $request)
    {
        return [];
    }
}
