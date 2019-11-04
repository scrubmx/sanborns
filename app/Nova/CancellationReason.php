<?php

namespace App\Nova;

use Illuminate\Http\Request;
use App\Nova\Fields\Computed;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class CancellationReason extends Resource
{
    /**
     * The model the resource corresponds to.
     *
     * @var string
     */
    public static $model = \App\Models\CancellationReason::class;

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

            Computed::make('Creado', function () {
                return $this->exists ? $this->created_at->format('F d, Y') : '—';
            })->onlyOnIndex(),
        ];
    }
}
