<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Eloquent\FactoryBuilder;

class MacrosServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerFactoryBuilderMacros();

        //
    }

    /**
     * @return void
     */
    protected function registerFactoryBuilderMacros() : void
    {
        FactoryBuilder::macro('firstOrCreate', function (array $values = []) : Model {
            /* @var \Illuminate\Database\Eloquent\FactoryBuilder $this */
            return $this->make()->firstOrCreate($this->raw($values));
        });
    }
}
