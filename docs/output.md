# Render the import map and preload tags

`HtmlRenderer::render()` writes the tags of the page's `<head>`: the
`<script type="importmap">` element, then preload links for individual
modules in the top-level imports.

```php
use Alto\ImportMap\ImportMap;
use Alto\ImportMap\Renderer\HtmlRenderer;

$map = (new ImportMap())
    ->add('app', '/assets/app.js', integrity: 'sha384-example')
    ->add('components/', '/assets/components/')
    ->add('legacy-widget', null)
    ->add('ui', '/assets/admin-ui.js', scope: '/admin/');

echo (new HtmlRenderer())->render($map);
```

```html
<script type="importmap">{"imports":{"app":"/assets/app.js","components/":"/assets/components/","legacy-widget":null},"scopes":{"/admin/":{"ui":"/assets/admin-ui.js"}},"integrity":{"/assets/app.js":"sha384-example"}}</script>
<link rel="modulepreload" href="/assets/app.js">
```

## The import map

The JSON holds the imports, the scopes, and the integrity hashes, blocked
imports included. The renderer escapes `<`, `>`, `&`, and quotes in it, so no
address can close the `<script>` element:

```php
use Alto\ImportMap\ImportMap;
use Alto\ImportMap\Renderer\HtmlRenderer;

$map = (new ImportMap())->add('app', '/assets/</script>.js');

echo (new HtmlRenderer())->render($map, preload: false);
```

```html
<script type="importmap">{"imports":{"app":"/assets/\u003C/script\u003E.js"}}</script>
```

An empty map renders as `{"imports":{}}`. The browser expects the imports
to be a JSON object even when there are no entries.

## Preload links

A module preload link starts downloading a module before the browser meets
its import. The renderer skips prefix mappings, blocked imports and scoped
entries. It escapes each URL for the `href` attribute. Integrity hashes stay
in the import map and are not copied to preload links.

Pass `preload: false` to write the import map alone, when the page preloads
modules another way.

## Custom renderers

`HtmlRenderer` implements `RendererInterface`, whose one method is
`render(ImportMap $map, bool $preload = true): string`. Implement it to add
attributes, such as a CSP nonce, to the tags.

## JSON and UTF-8

Use a JSON object as the root of the map. `fromJson()` throws
`Alto\ImportMap\Exception\InvalidArgumentException` for another root type
and PHP's `JsonException` for malformed JSON. `fromFile()` raises
`RuntimeException` when PHP cannot read the file. Keep names and addresses
in UTF-8 so `HtmlRenderer::render()` can encode them without a `JsonException`.
