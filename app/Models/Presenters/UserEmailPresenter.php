<?php

namespace App\Models\Presenters;

use Illuminate\Support\HtmlString;

class UserEmailPresenter extends Presenter
{
    /**
     * @return string
     */
    public function subject()
    {
        return $this->entity->subject ?? static::EN_DASH;
    }

    /**
     * @return string
     */
    public function sent_at()
    {
        return $this->date($this->entity->sent_at);
    }

    /**
     * @return string
     */
    public function opened_at()
    {
       return $this->date($this->entity->opened_at);
    }

    /**
     * @return \Illuminate\Support\HtmlString
     */
    public function state()
    {
        switch ($this->entity->state) {
            case 'sent':
                return new HtmlString('<i class="fa fa-send" style="color:green"></i>');
             case 'bounced':
                return new HtmlString('<i class="fa fa-send" style="color:blue"></i>');
             case 'rejected':
                return new HtmlString('<i class="fa fa-send" style="color:red"></i>');
             default:
                return new HtmlString('<i class="fa fa-send"></i>');
        }
    }

    /**
     * @return string
     */
    public function location()
    {
        return $this->entity->location ?? static::EN_DASH;
    }
}