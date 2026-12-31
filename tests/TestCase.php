<?php

namespace Rorecek\Ulid\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use Rorecek\Ulid\Facades\Ulid;
use Rorecek\Ulid\UlidServiceProvider;

abstract class TestCase extends Orchestra
{
    protected function setUp(): void
    {
        parent::setUp();

        $schema = $this->app['db']->connection()->getSchemaBuilder();

        $schema->create('categories', function ($table) {
            $table->char('id', 26)->primary();
            $table->string('name');
            $table->timestamps();
        });

        $schema->create('items', function ($table) {
            $table->char('id', 26)->primary();
            $table->char('category_id', 26);
            $table->string('name');
            $table->timestamps();
        });
    }

    protected function getPackageProviders($app)
    {
        return [UlidServiceProvider::class];
    }

    protected function getPackageAliases($app)
    {
        return ['Ulid' => Ulid::class];
    }

    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('database.default', 'testbench');
        $app['config']->set('database.connections.testbench', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }

    /**
     * Decode the millisecond timestamp from the first 10 characters of a ULID.
     */
    protected function timestampOf(string $ulid): int
    {
        $timestamp = 0;

        foreach (str_split(substr($ulid, 0, 10)) as $char) {
            $timestamp = $timestamp * 32 + strpos('0123456789abcdefghjkmnpqrstvwxyz', $char);
        }

        return $timestamp;
    }
}
