<?php

namespace Tests;

use Illuminate\Contracts\Console\Kernel;
use Illuminate\Database\Eloquent\FactoryBuilder;
use Illuminate\Database\Eloquent\Model;

trait CreatesApplication
{
    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        /** @var \Illuminate\Foundation\Application $app */
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        $this->afterApplicationCreated([$this, 'registerFactoryBuilderMacros']);

        return $app;
    }

    /**
     * Add necessary macros to factories.
     *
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
