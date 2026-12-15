# Entities 
[![GitHub license](https://img.shields.io/github/license/flash-global/entities.svg)](https://github.com/flash-global/entities)![continuousphp](https://img.shields.io/continuousphp/git-hub/flash-global/entities.svg)[![GitHub issues](https://img.shields.io/github/issues/flash-global/entities.svg)](https://github.com/flash-global/entities/issues)

Entities descriptors and helpers


## Requirements

Version 3 requires PHP 8.1 or later and is tested up to PHP 8.6. Applications still running on PHP 7.x must stay on version 1.

## Upgrading from 1.x to 3.0

- `AbstractEntity` now declares the native `ArrayAccess` signatures (`offsetExists(mixed $offset): bool`, `offsetGet(mixed $offset): mixed`, `offsetSet(mixed $offset, mixed $value): void`, `offsetUnset(mixed $offset): void`). A subclass overriding one of these methods must declare a compatible signature.
- `offsetSet()` no longer returns the value returned by the setter.
- `offsetUnset()` on an unknown property is now ignored instead of creating a dynamic property.

## Development

```
composer install
composer check   # phpcs, PHPCompatibility, PHPStan and PHPUnit
```
