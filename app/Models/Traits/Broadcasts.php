<?php

namespace App\Models\Traits;

trait Broadcasts
{
    /**
     * Returns the private broadcast channel name for the model.
     *
     * @return string
     */
    public function broadcastChannel()
    {
        return str_replace('\\', '.', static::class).'.'.$this->getKey();
    }
}
