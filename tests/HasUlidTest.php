<?php

namespace Rorecek\Ulid\Tests;

use Rorecek\Ulid\Tests\Models\Category;
use Rorecek\Ulid\Tests\Models\Item;

class HasUlidTest extends TestCase
{
    public function test_it_assigns_a_ulid_when_a_model_is_created()
    {
        $category = Category::create(['name' => 'Books']);

        $this->assertSame(1, preg_match('/^[0-9a-z]{26}$/', $category->id));
        $this->assertSame('Books', Category::find($category->id)->name);
    }

    public function test_relationships_and_eager_loading_work_with_ulid_keys()
    {
        $category = Category::create(['name' => 'Books']);
        $item = $category->items()->create(['name' => 'Dune']);

        $this->assertSame($category->id, $item->category->id);

        $loaded = Category::with('items')->find($category->id);
        $this->assertCount(1, $loaded->items);
        $this->assertSame($item->id, $loaded->items->first()->id);
    }

    public function test_the_id_cannot_be_changed_after_the_model_is_saved()
    {
        $category = Category::create(['name' => 'Books']);
        $id = $category->id;

        $category->id = 'something-else';
        $category->name = 'Novels';
        $category->save();

        $this->assertSame($id, $category->id);
        $this->assertSame('Novels', Category::find($id)->name);
    }

    public function test_an_id_set_by_hand_is_kept()
    {
        $category = Category::create(['id' => '01jgz1m3e8kq7x9v2n5t4bwhcr', 'name' => 'Books']);

        $this->assertSame('01jgz1m3e8kq7x9v2n5t4bwhcr', $category->id);
        $this->assertSame('Books', Category::find('01jgz1m3e8kq7x9v2n5t4bwhcr')->name);
    }

    public function test_an_id_set_by_a_saving_listener_is_kept()
    {
        Category::saving(function ($category) {
            if (! $category->exists) {
                $category->id = '01jgz1m3e8kq7x9v2n5t4bwhcs';
            }
        });

        $category = Category::create(['name' => 'Books']);

        $this->assertSame('01jgz1m3e8kq7x9v2n5t4bwhcs', $category->id);
        $this->assertSame('Books', Category::find('01jgz1m3e8kq7x9v2n5t4bwhcs')->name);
    }

    public function test_it_assigns_a_ulid_when_model_events_are_disabled()
    {
        $dispatcher = Category::getEventDispatcher();
        Category::unsetEventDispatcher();

        try {
            $category = Category::create(['name' => 'Books']);
        } finally {
            Category::setEventDispatcher($dispatcher);
        }

        $this->assertSame(1, preg_match('/^[0-9a-z]{26}$/', $category->id));
        $this->assertSame('Books', Category::find($category->id)->name);
    }

    public function test_creating_listeners_see_the_ulid()
    {
        $seen = null;
        Category::creating(function ($category) use (&$seen) {
            $seen = $category->id;
        });

        $category = Category::create(['name' => 'Books']);

        $this->assertNotNull($seen);
        $this->assertSame($category->id, $seen);
    }

    public function test_ulids_sort_models_in_creation_order()
    {
        $category = Category::create(['name' => 'Books']);

        $created = [];
        for ($i = 0; $i < 20; $i++) {
            $created[] = Item::create(['name' => "Item $i", 'category_id' => $category->id])->id;
        }

        $this->assertSame($created, Item::orderBy('id')->pluck('id')->all());
    }
}
