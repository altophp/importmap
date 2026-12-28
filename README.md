<h1 align="center">
  <a href="https://altophp.com/importmap">
    <img src=".github/alto-importmap.svg" alt="ALTO Importmap">
  </a>
</h1>

Build, combine and render JavaScript import maps in PHP.

<p align="center">
  <img alt="PHP Version" src="https://img.shields.io/badge/PHP-8.3%2B-00B7FF?logoColor=00B7FF&amp;labelColor=050608">
  <img alt="CI" src="https://img.shields.io/github/actions/workflow/status/altophp/importmap/CI.yml?branch=main&amp;label=Tests&amp;labelColor=050608&amp;color=00B7FF">
  <a href="https://packagist.org/packages/alto/importmap"><img alt="Packagist" src="https://img.shields.io/packagist/v/alto/importmap?label=Packagist&amp;labelColor=050608&amp;color=00B7FF"></a>
  <img alt="License" src="https://img.shields.io/github/license/altophp/importmap?label=License&amp;labelColor=050608&amp;color=00B7FF">
  <a href="https://github.com/sponsors/smnandre"><img alt="GitHub Sponsors" src="https://img.shields.io/github/sponsors/smnandre?logo=githubsponsors&amp;logoColor=00B7FF&amp;label=%20Sponsor&amp;labelColor=050608&amp;color=00B7FF"></a>
</p>

ALTO Importmap maps module names such as `app` to URLs. Render the map
and preload links for the browser, or resolve an import in PHP.

## Installation

```bash
composer require alto/importmap
```

ALTO Importmap requires PHP 8.3 or later, with no extension and no other
Composer package.

## Quick Start

```php
<?php

require __DIR__.'/vendor/autoload.php';

use Alto\ImportMap\ImportMap;
use Alto\ImportMap\Renderer\HtmlRenderer;

$map = (new ImportMap())
    ->add('app', '/assets/app.js')
    ->add('lit', 'https://cdn.jsdelivr.net/npm/lit@3/+esm');

echo (new HtmlRenderer())->render($map);
```

```html
<script type="importmap">{"imports":{"app":"/assets/app.js","lit":"https://cdn.jsdelivr.net/npm/lit@3/+esm"}}</script>
<link rel="modulepreload" href="/assets/app.js">
<link rel="modulepreload" href="https://cdn.jsdelivr.net/npm/lit@3/+esm">
```

## Documentation

- [Installation](docs/installation.md)
- [Getting started](docs/getting-started.md)
- [Add imports](docs/imports.md): exact and prefix imports, scopes, integrity, resolution
- [Combine maps](docs/packages.md): load and combine maps
- [Render map](docs/output.md): the import map and preload tags
- [Cache the map](docs/caching.md)
- [Errors](docs/errors.md)

## Contributing

Contributions of all kinds are welcome. Visit the
[project on GitHub](https://github.com/altophp/importmap) to
[report a bug](https://github.com/altophp/importmap/issues/new),
[suggest a feature](https://github.com/altophp/importmap/issues/new), or
[open a pull request](https://github.com/altophp/importmap/pulls).

Before submitting code, run:

```bash
# Runs PHP CS Fixer, PHPStan, and PHPUnit
composer qa
```

Changes to public behavior should include tests and documentation.

## Support

ALTO ImportMap is open source and independently maintained by
[Simon André](https://smnandre.dev). If it is useful to your work, you can
support its continued development through
[GitHub Sponsors](https://github.com/sponsors/smnandre).

Sharing the package or
[starring it on GitHub](https://github.com/altophp/importmap) also helps.

## License

ALTO ImportMap is released by [ALTO PHP](https://altophp.com) under the
[MIT License](LICENSE).
