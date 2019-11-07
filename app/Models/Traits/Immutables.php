<?php

namespace App\Models\Traits;

use LogicException;

trait Immutables
{
    /**
     * Set a given attribute on the model.
     *
     * @override \Illuminate\Database\Eloquent\Model
     *
     * @param  string  $key
     * @param  mixed  $value
     * @return mixed
     * @throws \LogicException
     */
    public function setAttribute($key, $value)
    {
        if (! property_exists($this, 'immutables')) {
            throw new LogicException('Class must define an $immutables array property.');
        }

        // First we will check for the presence of the attribute in the immutables
        // array property if found then we'll check if a value has already been
        // set in the model attributes. If both conditions are met just bail.
        if (in_array($key, $this->getImmutables()) && $this->getAttributeValue($key)) {
            return $this;
        }

        return parent::setAttribute($key, $value);
    }

    /**
     * Get the attributes that should be immutable.
     *
     * @return array
     */
    public function getImmutables()
    {
        return $this->immutables;
    }
}
