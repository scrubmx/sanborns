<?php
namespace App\Models\Presenters;

class UserPresenter extends Presenter
{
    /**
     * @var \App\Models\User
     */
    protected $model;

    /**
     * @return string
     */
    public function phone() : string
    {
        return $this->model->phone
            ? preg_replace('/(\d{2})(\d{4})(\d{4})/', '($1) $2-$3', $this->model->phone)
            : self::EN_DASH;
    }
}
