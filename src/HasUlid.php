<?php
namespace Rorecek\Ulid;

use Illuminate\Database\Eloquent\Builder;

trait HasUlid
{
    protected static function bootHasUlid()
    {
        // The ID of a saved model can't be changed
        static::saving(function ($model) {
            $originalUlid = $model->getOriginal('id');
            if ($model->exists && $originalUlid !== $model->id) {
                $model->id = $originalUlid;
            }
        });
    }

    /**
     * Assign the ULID right before the insert, like Laravel's own HasUlids trait,
     * so it is set even when model events are disabled and keeps an ID set by hand.
     */
    protected function performInsert(Builder $query)
    {
        if (! $this->id) {
            $this->id = \Ulid::generate();
        }

        return parent::performInsert($query);
    }

    public function getIncrementing()
    {
        return false;
    }

    public function getKeyType()
    {
        return 'string';
    }
}
