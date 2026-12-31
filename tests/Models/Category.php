<?php

namespace Rorecek\Ulid\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Rorecek\Ulid\HasUlid;

class Category extends Model
{
    use HasUlid;

    protected $guarded = [];

    public function items()
    {
        return $this->hasMany(Item::class);
    }
}
