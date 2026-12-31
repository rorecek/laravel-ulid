# Changelog

All notable changes to `rorecek/laravel-ulid` are documented in this file. The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

## [2.1.0] - 2026-12-31

### Changed
- `HasUlid` assigns the ULID right before the insert instead of in a `creating` listener, like Laravel's own `HasUlids` trait. Models now get an ID even when model events are disabled, for example with `saveQuietly()`, `Model::withoutEvents()` or `Event::fake()` in tests ([#9](https://github.com/rorecek/laravel-ulid/issues/9)).
- An ID you set yourself on a new model, for example with `Model::create(['id' => $ulid])`, is now kept instead of replaced. Make sure `id` isn't mass assignable if you fill models from user input. The ID of a saved model still can't be changed.

### Fixed
- `creating` and `saving` listeners registered before a model is first used, for example `Post::creating(...)` in a service provider, now see the ULID and can set their own ([#9](https://github.com/rorecek/laravel-ulid/issues/9)).

## [2.0.9] - 2026-12-31

### Fixed
- Require PHP 7.1 in `composer.json`. Every 2.x release has used PHP 7.1 syntax, so the package never ran on PHP 7.0 even though Composer allowed installing it there.

### Changed
- Rewrote the README with a requirements overview, migration examples for Laravel 9.31+ (`ulid()`, `foreignUlid()`) and older versions, and a section on ordering guarantees. Added this changelog.

## [2.0.8] - 2026-12-31

### Fixed
- ULIDs generated in the same millisecond now keep the real timestamp and increment the random part, as the [ULID spec](https://github.com/ulid/spec#monotonicity) describes. Previously the timestamp moved forward by 1 ms for each of them, so a burst of 10,000 IDs pushed timestamps about 10 seconds into the future, and IDs created by other processes meanwhile sorted before older records ([#10](https://github.com/rorecek/laravel-ulid/issues/10)).
- The `Ulid` facade and the `Contracts\Factory` binding now share one sequence, so mixing them no longer produces unordered IDs.
- `UlidServiceProvider::provides()` referenced a class that doesn't exist.

## [2.0.7] - 2026-12-31

### Added
- Support for Laravel 11, 12 and 13 ([#17](https://github.com/rorecek/laravel-ulid/issues/17)).

## [2.0.6] - 2023-06-25

### Added
- Support for Laravel 10 ([#14](https://github.com/rorecek/laravel-ulid/pull/14), thanks [@Xatta-Trone](https://github.com/Xatta-Trone)).

## [2.0.5] - 2022-02-09

### Added
- Support for Laravel 9.

## [2.0.4] - 2021-01-07

### Added
- Support for PHP 8 ([#8](https://github.com/rorecek/laravel-ulid/issues/8)).

### Fixed
- `HasUlid` now declares a `string` key type, so relationships that load many models match ULID keys correctly ([#5](https://github.com/rorecek/laravel-ulid/issues/5), [#6](https://github.com/rorecek/laravel-ulid/pull/6), thanks [@richardnbanks](https://github.com/richardnbanks)).
- `HasUlid` boots through `bootHasUlid()` instead of overriding `boot()`, so models using the trait can define their own `boot()` method ([#7](https://github.com/rorecek/laravel-ulid/pull/7), thanks [@vov41knk](https://github.com/vov41knk)).

## [2.0.3] - 2020-04-12

### Added
- Support for Laravel 7 and 8.

## [2.0.2] - 2019-11-03

### Added
- Support for Laravel 6 ([#3](https://github.com/rorecek/laravel-ulid/issues/3), [#4](https://github.com/rorecek/laravel-ulid/pull/4), thanks [@paulm17](https://github.com/paulm17)).

## [2.0.1] - 2019-08-28

### Changed
- `HasUlid` marks the model as non-incrementing, so models no longer need `public $incrementing = false;` ([#1](https://github.com/rorecek/laravel-ulid/issues/1)).

## [2.0.0] - 2017-08-29

### Added
- `Ulid` facade, `Contracts\Factory` interface and `UlidServiceProvider`, registered automatically through Laravel package discovery.

### Changed
- The package now requires Laravel 5.3 or newer and PHP 7.1.
- `Ulid::generate()` is no longer a static method on `Rorecek\Ulid\Ulid`. Use the `Ulid` facade or resolve `Rorecek\Ulid\Contracts\Factory` from the container instead.

## [1.0.0] - 2017-08-27

### Added
- Initial release: a ULID generator and the `HasUlid` trait for Eloquent models.

[2.1.0]: https://github.com/rorecek/laravel-ulid/compare/v2.0.9...v2.1.0
[2.0.9]: https://github.com/rorecek/laravel-ulid/compare/v2.0.8...v2.0.9
[2.0.8]: https://github.com/rorecek/laravel-ulid/compare/v2.0.7...v2.0.8
[2.0.7]: https://github.com/rorecek/laravel-ulid/compare/v2.0.6...v2.0.7
[2.0.6]: https://github.com/rorecek/laravel-ulid/compare/v2.0.5...v2.0.6
[2.0.5]: https://github.com/rorecek/laravel-ulid/compare/v2.0.4...v2.0.5
[2.0.4]: https://github.com/rorecek/laravel-ulid/compare/v2.0.3...v2.0.4
[2.0.3]: https://github.com/rorecek/laravel-ulid/compare/v2.0.2...v2.0.3
[2.0.2]: https://github.com/rorecek/laravel-ulid/compare/v2.0.1...v2.0.2
[2.0.1]: https://github.com/rorecek/laravel-ulid/compare/v2.0.0...v2.0.1
[2.0.0]: https://github.com/rorecek/laravel-ulid/compare/v1.0.0...v2.0.0
[1.0.0]: https://github.com/rorecek/laravel-ulid/releases/tag/v1.0.0
