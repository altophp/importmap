# CHANGELOG

## [1.0.1] - 2026-12-29

### Fixed

- Serialize an empty map as `{"imports":{}}` so browsers accept it.
- Omit prefix mappings ending in `/` from `modulepreload` links.
- Throw `ResolutionFailedException` when a matching prefix maps to `null`,
  including prefixes inside a scope.
- Keep entries for the scope `"0"` in that scope. Reject an empty scope with
  `InvalidEntryException`.
- Throw `InvalidArgumentException` when `ImportMap::fromJson()` receives
  valid JSON whose top-level value is a list or scalar.

## 1.0.0

* Initial release

[1.0.1]: https://github.com/altophp/importmap/compare/v1.0.0...v1.0.1
