# Combine the maps of several packages

A page often needs modules from several packages, each shipping its own
import map. Build one map per package, then merge them into the map the page
renders.

```php
use Alto\ImportMap\ImportMap;

$page = (new ImportMap())->add('app', '/assets/app.js');
$charts = (new ImportMap())->add('charts', '/bundles/charts/charts.js');

$page->merge($charts);

echo json_encode($page, JSON_UNESCAPED_SLASHES);
```

```json
{"imports":{"app":"/assets/app.js","charts":"/bundles/charts/charts.js"}}
```

`merge()` changes the map it is called on and returns it.

## Merge rules

- Top-level imports merge by specifier, and integrity hashes by address: the
  incoming map wins.
- Scopes merge by prefix: an incoming scope replaces the whole scope of the
  same prefix.

When two packages add entries to one scope, add them to a single map rather
than merging two maps:

```php
use Alto\ImportMap\ImportMap;

$admin = (new ImportMap())->add('ui', '/admin/ui.js', scope: '/admin/');
$admin->merge((new ImportMap())->add('charts', '/admin/charts.js', scope: '/admin/'));

echo json_encode($admin->scopes, JSON_UNESCAPED_SLASHES);
```

```json
{"/admin/":{"charts":"/admin/charts.js"}}
```

## Load a map from JSON

`fromJson()` reads the JSON of an import map, as a package may ship it in a
manifest:

```php
use Alto\ImportMap\ImportMap;

$editor = ImportMap::fromJson('{"imports":{"editor":"/assets/editor.js"}}');

foreach ($editor as $specifier => $address) {
    echo $specifier, ' -> ', $address, "\n";
}
```

```text
editor -> /assets/editor.js
```

`fromFile()` reads the same JSON from a file. Iterating a map, and `count()`,
cover the top-level imports; the `scopes` and `integrity` properties hold the
rest.
