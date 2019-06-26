<?php

namespace App\Nova;

use Illuminate\Http\Request;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Fields\{ Text, Select, Textarea };

class Faq extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\Faq::class;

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

            Text::make('Categoria', 'category')
                ->sortable()
                ->onlyOnIndex(),

            Select::make('Categoria', 'category')->options([
                'usuario' => 'Usuario',
                'cuenta' => 'Cuenta',
            ])
                ->rules('required')
                ->hideFromIndex(),

            Textarea::make('Contenido', 'content')
                ->sortable()
                ->hideFromIndex(),
        ];
    }
}
