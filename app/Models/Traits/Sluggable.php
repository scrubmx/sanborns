<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait Sluggable
{
    /**
     * Boot the sluggable trait for a model.
     *
     * @return void
     */
    public static function bootSluggable() : void
    {
        static::creating(function (Model $model) {
            $model->addSlug();
        });

        static::updating(function (Model $model) {
            $model->addSlug();
        });
    }

    /**
     * Execute the query and get the first result or throw an exception.
     *
     * @param  string  $slug
     * @param  array  $columns
     * @return static|null
     */
    public static function findBySlug(string $slug, $columns = ['*'])
    {
        $column = (new static)->saveSlugTo();

        return static::where($column, $slug)->first($columns);
    }

    /**
     * Return the column name to generate the slug from.
     *
     * @return string
     */
    public function buildSlugFrom() : string
    {
        return $this->sluggable['build_from'] ?? 'title';
    }

    /**
     * Return the column name to save the slug to.
     *
     * @return string
     */
    public function saveSlugTo() : string
    {
        return $this->sluggable['save_to'] ?? 'slug';
    }

    /**
     * Add the slug to the model.
     *
     * @return void
     */
    public function addSlug() : void
    {
        $key = $this->saveSlugTo();

        if ($this->isClean($key)) {
            $slug = $this->makeSlugUnique($this->generateNonUniqueSlug());
            $this->setAttribute($key, $slug);
        }
    }

    /**
     * Generate a non unique slug for this record.
     *
     * @return string
     */
    protected function generateNonUniqueSlug() : string
    {
        return Str::slug($this->getAttribute($this->buildSlugFrom()));
    }

    /**
     * Make the given slug unique.
     *
     * @param  string  $slug
     * @param  int  $suffix
     * @return string
     */
    protected function makeSlugUnique(string $slug, int $suffix = 1) : string
    {
        $originalSlug = $this->generateNonUniqueSlug();

        while ($this->otherRecordExistsWithSlug($slug) || empty($slug)) {
            $slug = $originalSlug.'-'.$suffix++;
        }

        return $slug;
    }

    /**
     * Determine if a record exists with the given slug.
     *
     * @param  string  $slug
     * @return bool
     */
    protected function otherRecordExistsWithSlug(string $slug) : bool
    {
        return static::where($this->saveSlugTo(), $slug)
            ->where($this->getKeyName(), '!=', $this->getKey() ?? '0')
            ->withoutGlobalScopes()
            ->exists();
    }

    /**
     * Get the route key for the model.
     *
     * @return string
     */
    public function getRouteKeyName()
    {
        return $this->saveSlugTo();
    }
}
