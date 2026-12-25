# Changelog

All notable changes to `tmdb-php` will be documented in this file.

## 1.2.0 - 2026-12-25

### What's Changed

* Add free and ad-supported watch providers (`free` and `ads` in `WatchProviderList`)
* Accept watch providers without a logo: `WatchProvider::$logo_path` can be null
* Accept cast credits without a character name: `character` can be null in `CastCredit`, `CastRole`, `MovieCastCredit` and `TvCastCredit`

**Full Changelog**: https://github.com/chiiya/tmdb-php/compare/1.1.0...1.2.0

## 1.0.0 - 2025-08-02

### What's Changed

* Remove deprecated spatie/data-transfer-object dependency
* Bump dependabot/fetch-metadata from 1.5.1 to 1.6.0 by @dependabot\[bot\] in https://github.com/chiiya/tmdb-php/pull/8
* Bump stefanzweifel/git-auto-commit-action from 4 to 5 by @dependabot\[bot\] in https://github.com/chiiya/tmdb-php/pull/10
* Bump actions/checkout from 3 to 4 by @dependabot\[bot\] in https://github.com/chiiya/tmdb-php/pull/9
* Bump ramsey/composer-install from 1 to 2 by @dependabot\[bot\] in https://github.com/chiiya/tmdb-php/pull/4

**Full Changelog**: https://github.com/chiiya/tmdb-php/compare/0.2.9...1.0.0
