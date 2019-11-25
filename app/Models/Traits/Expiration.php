<?php

namespace App\Models\Traits;

use App\Models\Scopes\UnexpiredScope;
use Illuminate\Database\Eloquent\Builder;

trait Expiration
{
    /**
     * The "booting" method of the trait.
     *
     * @return void
     */
    public static function bootExpiration()
    {
        static::addGlobalScope(new UnexpiredScope);
    }

    /**
     * Check if it is expired.
     *
     * @return bool
     */
    public function isExpired() : bool
    {
        return ! $this->isNotExpired();
    }

    /**
     * Check if it is expired.
     *
     * @return bool
     */
    public function isNotExpired() : bool
    {
        return (bool) optional($this->expires_at)->isFuture();
    }

    /**
     * Scope a query to only include expired resources.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeExpired(Builder $query) : Builder
    {
        return $query->withoutGlobalScope(UnexpiredScope::class)
                     ->whereDate($this->getTable().'.expires_at', '<=', $this->freshTimestamp())
                     ->orWhereNull($this->getTable().'.expires_at');
    }

    /**
     * Scope a query to only include not expired resources.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeUnexpired(Builder $query) : Builder
    {
        return $query->withoutGlobalScope(UnexpiredScope::class)
                     ->whereDate($this->getTable().'.expires_at', '>', $this->freshTimestamp());
    }

    /**
     * Alias of unexpired scope.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNotExpired(Builder $query) : Builder
    {
        return $this->scopeUnexpired($query);
    }
}
