<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $name
 * @property string $slug
 */
class Role extends Model
{
    use Traits\Sluggable;

    const ADMIN = 'administrator';
    const DEVELOPER = 'developer';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = ['name'];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Return the column name to generate the slug from.
     *
     * @return string
     */
    public function buildSlugFrom() : string
    {
        return 'name';
    }

    /**
     * Get an instance of the "Administrator" role.
     *
     * @return \App\Models\Role
     */
    public static function admin() : self
    {
        return static::findBySlug(static::ADMIN);
    }

    /**
     * Get an instance of the "Developer" role.
     *
     * @return \App\Models\Role
     */
    public static function dev() : self
    {
        return static::findBySlug(static::DEVELOPER);
    }
}
