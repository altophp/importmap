# Getting started

This tour builds the import map of a page, renders its tags, and checks where
a module resolves.

## Build the map

Save this script as `map.php` next to `vendor/`, then run `php map.php`:

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Alto\ImportMap\ImportMap;

$map = (new ImportMap())
    ->add('app', '/assets/app.js')
    ->add('lit', 'https://cdn.jsdelivr.net/npm/lit@3/+esm')
    ->add('components/', '/assets/components/');

echo count($map), " imports\n";
```

```text
3 imports
```

`app` and `lit` are exact imports: one name, one file. `components/` is a
prefix import: every module under that name maps to a file under that
folder. Prefix mappings never generate a module preload link.

## Render the tags

`HtmlRenderer` writes the `<script type="importmap">` element for the page's
`<head>`. Here without preload links, which [Render map](output.md) covers:

```php
// Continued from the previous snippet.

use Alto\ImportMap\Renderer\HtmlRenderer;

echo (new HtmlRenderer())->render($map, preload: false), "\n";
```

```html
<script type="importmap">{"imports":{"app":"/assets/app.js","lit":"https://cdn.jsdelivr.net/npm/lit@3/+esm","components/":"/assets/components/"}}</script>
```

Put it before the first `<script type="module">` of the page.

## Resolve a module

`NativeResolver` answers in PHP the question the browser asks: which file
does this import load?

```php
// Continued from the previous snippet.

use Alto\ImportMap\Resolver\NativeResolver;

$resolver = new NativeResolver();

echo $resolver->resolve('components/dialog.js', $map)['url'], "\n";
```

```text
/assets/components/dialog.js
```

[Add imports](imports.md) covers scopes, integrity, and blocked imports.
