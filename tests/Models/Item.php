<?php

namespace Rorecek\Ulid\Tests\Models;

use Illuminate\Database\Eloquent\Model;
use Rorecek\Ulid\HasUlid;

class Item extends Model
{
    use HasUlid;

    protected $guarded = [];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
