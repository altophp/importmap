# Cache the rendered map

Rendering a map is fast, but building it may not be: reading the manifests
of many packages, merging their maps. Cache the rendered tags in your
application, under a key made from the final map:

```php
use Alto\ImportMap\ImportMap;
use Alto\ImportMap\Renderer\HtmlRenderer;

$map = (new ImportMap())->add('app', '/assets/app.js');

$key = 'importmap.'.hash('xxh128', json_encode($map, JSON_THROW_ON_ERROR));

$cache = [];
$cache[$key] ??= (new HtmlRenderer())->render($map);

echo $key, "\n";
```

```text
importmap.173ccac660185b5e30ae7b8437f48992
```

The key changes with any import, scope, or integrity hash, and with their
order, so a new map never reads an old entry.

Derive the key once the map is complete: `add()` and `merge()` change the
map in place, after which the key no longer matches. When a page renders the
map with and without preload links, cache the two under two keys.
