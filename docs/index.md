# ALTO Importmap

An import map tells the browser where each JavaScript module lives, so your
code can write `import 'app'` without a bundler. ALTO Importmap builds the
map in PHP, combines the maps of several packages, renders the HTML tags,
and resolves a module the way the browser will.

```php
use Alto\ImportMap\ImportMap;
use Alto\ImportMap\Renderer\HtmlRenderer;

$map = (new ImportMap())->add('app', '/assets/app.js');

echo (new HtmlRenderer())->render($map);
```

```html
<script type="importmap">{"imports":{"app":"/assets/app.js"}}</script>
<link rel="modulepreload" href="/assets/app.js">
```

## Documentation

- [Installation](installation.md): requirements, install, verify.
- [Getting started](getting-started.md): build a map, render it, and resolve
  a module.
- [Add imports](imports.md): exact and prefix imports, scopes, integrity, and
  resolution.
- [Combine maps](packages.md): load maps from JSON and combine them.
- [Render map](output.md): the import map and preload tags.
- [Cache the map](caching.md): reuse the rendered tags across requests.
- [Errors](errors.md): the exceptions and what raises them.
