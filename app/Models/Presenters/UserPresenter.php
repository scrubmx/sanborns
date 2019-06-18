<?php
namespace App\Models\Presenters;

class UserPresenter extends Presenter
{
    /**
     * Display the full name of the user capitalized.
     *
     * @return mixed|string
     */
    public function full_name()
    {
        return ucwords(strtolower($this->entity->name));
    }
    
    /**
     * @return string
     */
    public function created_at()
    {
        return ucfirst($this->entity->created_at->format('F j, Y'));
    }

    /**
     * @return string
     */
    public function deleted_at()
    {
        if (is_null($this->entity->deleted_at)) {
            return static::EN_DASH;
        }

        return ucfirst($this->entity->deleted_at->format('F j, Y'));
    }

    /**
     * @return string
     */
    public function cancelled_at()
    {
        return $this->date($this->entity->subscription()->first()->cancelled_at) ? : static::EN_DASH;
    }

    /**
     * @return string
     */
    public function ends_at()
    {
        return $this->date($this->entity->gracePeriod->ends_at) ? : static::EN_DASH;
    }

    /**
     * @return string
     */
    public function deleted_by()
    {
        if ($this->entity->isActive()) {
            return '—';
        }

        if ($this->entity->deleted_by == $this->entity->id) {
            return 'Cuenta propia';
        }

        if (is_null($this->entity->who_deleted_it)) {
            return 'Usuario desconocido';
        }

        $id = $this->entity->deleted_by;
        $name = ucwords(strtolower($this->entity->who_deleted_it->name));

        return $name.', usuario con ID #'.$id;
    }

    /**
     * @return string
     */
    public function cancellation_reason_title()
    {
        if ($this->entity->hasCancellationReason()) {
            return $this->entity->cancellation->cancellationReason()->withTrashed()->first()->title;
        }

        return static::EN_DASH;
    }

    /**
     * @return string
     */
    public function cancellation_notes()
    {
        if ($this->entity->hasCancellationReason()) {
            return $this->entity->cancellation->notes;
        }

        return static::EN_DASH;
    }

    /**
     * @return string
     */
    public function folio()
    {
        if ($this->entity->hasCancellationFolio()) {
            return $this->entity->cancellation->folio;
        }
        return static::EN_DASH;
    }

    /**
     * @return string
     */
    public function phone()
    {
        return $this->entity->phone ? : static::EN_DASH;
    }

    /**
     * @return string
     */
    public function type()
    {
        return $this->entity->type ? : static::EN_DASH;
    }

    /**
     * @return string
     */
    public function location()
    {
        return $this->entity->location ? : 'Sin ubicación';
    }

    /**
     * @return string
     */
    public function benefits()
    {
        if (is_null($this->entity->benefits()->first())) {
            return 'Sin beneficios';
        }

        $this->entity->benefits->map->title->implode(' | ');
    }

    /**
     * @return string
     */
    public function first_login()
    {
        return $this->entity->first_login ? : static::EN_DASH;
    }
}