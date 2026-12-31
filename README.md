# Laravel ULID

[![Latest Version on Packagist](https://img.shields.io/packagist/v/rorecek/laravel-ulid.svg?style=flat-square)](https://packagist.org/packages/rorecek/laravel-ulid)
[![Tests](https://github.com/rorecek/laravel-ulid/actions/workflows/run-tests.yml/badge.svg)](https://github.com/rorecek/laravel-ulid/actions/workflows/run-tests.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/rorecek/laravel-ulid.svg?style=flat-square)](https://packagist.org/packages/rorecek/laravel-ulid)
[![MIT Licensed](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)

This package gives your Eloquent models [ULID](https://github.com/ulid/spec) primary keys. Add the `HasUlid` trait to a model and every new record gets a unique, time-sortable ID automatically.

```php
use Illuminate\Database\Eloquent\Model;
use Rorecek\Ulid\HasUlid;

class Order extends Model
{
    use HasUlid;
}

$order = Order::create(['total' => 4200]);

$order->id; // "01jgz1m3e8kq7x9v2n5t4bwhcr"
```

## Highlights

- **Works on every Laravel version from 5.3 to 13**, and on PHP 7.1 and newer.
- **Sortable by creation time**: ULIDs start with a millisecond timestamp, so `orderBy('id')` lists records in the order they were created.
- **Strictly ordered within a process**: IDs generated in the same millisecond still sort correctly, following the [ULID spec](https://github.com/ulid/spec#monotonicity).
- **Compact and URL safe**: 26 lowercase characters, no dashes, no special characters.
- **Compatible with Laravel's built-in `HasUlids` trait**: same lowercase format, so you can switch later without touching stored IDs.

## What is a ULID?

A ULID is a 128-bit identifier like a UUID, written as 26 characters in Crockford's Base32:

```
 01jgz1m3e8      kq7x9v2n5t4bwhcr

|----------|    |----------------|
 Timestamp          Randomness
  48 bits            80 bits
```

Compared to auto-incrementing integers, ULIDs don't reveal how many records you have, can be generated before a record is saved, and never collide across databases or servers. Compared to UUID v4, they are shorter and sortable, which keeps database indexes compact and fast.

## Requirements

| Laravel     | PHP                                        |
|-------------|--------------------------------------------|
| 5.3 – 13.x  | 7.1 or newer, as required by your Laravel version |

## Installation

Install the package via Composer:

```bash
composer require rorecek/laravel-ulid
```

On Laravel 5.5 and newer, the service provider and the `Ulid` facade are registered automatically.

On Laravel 5.3 and 5.4, register the service provider and the facade in `config/app.php` yourself:

```php
'providers' => [
    // ...
    Rorecek\Ulid\UlidServiceProvider::class,
],

'aliases' => [
    // ...
    'Ulid' => Rorecek\Ulid\Facades\Ulid::class,
],
```

## Usage

### Preparing your migrations

A ULID is stored in a 26 character column. On Laravel 9.31 and newer, use the framework's built-in column helpers:

```php
Schema::create('orders', function (Blueprint $table) {
    $table->ulid('id')->primary();
    $table->foreignUlid('customer_id')->constrained();
    $table->integer('total');
    $table->timestamps();
});
```

Always pass the column name to `ulid()`, because its default column name isn't `id`.

On Laravel 9.30 and older, use `char` columns instead:

```php
Schema::create('orders', function (Blueprint $table) {
    $table->char('id', 26)->primary();
    $table->char('customer_id', 26);
    $table->foreign('customer_id')->references('id')->on('customers');
    $table->integer('total');
    $table->timestamps();
});
```

### Adding ULIDs to your models

Use the `HasUlid` trait. It generates the ID when the model is created and tells Eloquent that the key is a non-incrementing string:

```php
use Illuminate\Database\Eloquent\Model;
use Rorecek\Ulid\HasUlid;

class Order extends Model
{
    use HasUlid;

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
```

Everything else works as usual: finding models, relationships, eager loading, and route model binding.

```php
$order = Order::find('01jgz1m3e8kq7x9v2n5t4bwhcr');

$customer->orders()->create(['total' => 4200]);

Route::get('/orders/{order}', function (Order $order) {
    return $order;
});
// GET /orders/01jgz1m3e8kq7x9v2n5t4bwhcr
```

You can also set the ID yourself, for example when importing records that already have a ULID:

```php
Order::create(['id' => '01jgz1m3e8kq7x9v2n5t4bwhcr', 'total' => 4200]);
```

The primary key column must be named `id`. Once a model is saved, its ID can't be changed.

### Generating ULIDs manually

Generate a ULID anywhere in your app with the `Ulid` facade:

```php
use Rorecek\Ulid\Facades\Ulid;

Ulid::generate(); // "01jgz1m3e9a4f8w0c6yzr2pkdt"
```

Or inject the generator, for example into a job's `handle` method or a controller action:

```php
use Rorecek\Ulid\Contracts\Factory as UlidFactory;

class ImportOrders implements ShouldQueue
{
    public function handle(UlidFactory $ulid)
    {
        $batchId = $ulid->generate();
        // ...
    }
}
```

### Ordering

ULIDs sort by the millisecond they were generated in, so this lists orders from oldest to newest:

```php
Order::orderBy('id')->get();
```

Within one PHP process, ULIDs are strictly ordered: when several fall into the same millisecond, the random part is incremented by one. ULIDs generated by different processes (for example parallel requests or queue workers) in the same millisecond have no guaranteed order between them. If you need the exact insertion order, sort by an auto-incrementing column.

### Using Laravel's built-in ULIDs

Since Laravel 9.31, the framework ships its own `HasUlids` trait. Both produce the same lowercase ULID format, so the IDs this package created stay valid if you switch to it later. This package keeps working on every Laravel version, including the ones without built-in ULID support.

## Testing

```bash
composer test
```

## Changelog

Please see the [changelog](CHANGELOG.md) for what has changed in each release.

## Contributing

Found a bug or have an idea? Please [open an issue](https://github.com/rorecek/laravel-ulid/issues) or, better yet, send a pull request.

## Security

If you discover a security issue, please email [info@laravelist.com](mailto:info@laravelist.com) instead of using the issue tracker.

## Credits

- [Pavel Rorecek](https://github.com/rorecek)
- [All contributors](https://github.com/rorecek/laravel-ulid/graphs/contributors)

Originally based on [robinvdvleuten/php-ulid](https://github.com/robinvdvleuten/php-ulid).

## License

The MIT License (MIT). Please see the [license file](LICENSE) for more information.
