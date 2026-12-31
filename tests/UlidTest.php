<?php

namespace Rorecek\Ulid\Tests;

use Rorecek\Ulid\Contracts\Factory;
use Rorecek\Ulid\Facades\Ulid;

class UlidTest extends TestCase
{
    public function test_it_generates_a_lowercase_crockford_base32_ulid()
    {
        $ulid = Ulid::generate();

        $this->assertSame(1, preg_match('/^[0-9abcdefghjkmnpqrstvwxyz]{26}$/', $ulid), "Invalid ULID: $ulid");
    }

    public function test_the_timestamp_is_the_current_time()
    {
        $before = (int) floor(microtime(true) * 1000);
        $ulid = Ulid::generate();
        $after = (int) floor(microtime(true) * 1000);

        $this->assertGreaterThanOrEqual($before, $this->timestampOf($ulid));
        $this->assertLessThanOrEqual($after, $this->timestampOf($ulid));
    }

    public function test_ulids_from_one_process_are_strictly_ordered_and_unique()
    {
        $ulids = [];
        for ($i = 0; $i < 10000; $i++) {
            $ulids[] = Ulid::generate();
        }

        $sorted = $ulids;
        sort($sorted, SORT_STRING);

        $this->assertSame($sorted, $ulids);
        $this->assertCount(10000, array_unique($ulids));
    }

    public function test_a_burst_of_ulids_does_not_push_the_timestamp_into_the_future()
    {
        for ($i = 0; $i < 10000; $i++) {
            $ulid = Ulid::generate();
        }

        $this->assertLessThanOrEqual((int) floor(microtime(true) * 1000), $this->timestampOf($ulid));
    }

    public function test_the_facade_and_the_container_binding_share_one_sequence()
    {
        $ulids = [];
        for ($i = 0; $i < 1000; $i++) {
            $ulids[] = Ulid::generate();
            $ulids[] = $this->app->make(Factory::class)->generate();
        }

        $sorted = $ulids;
        sort($sorted, SORT_STRING);

        $this->assertSame($sorted, $ulids);
    }
}
