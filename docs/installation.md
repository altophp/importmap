# Installation

ALTO Importmap needs PHP 8.3 or later, with no extension and no other
Composer package.

## Requirements

- PHP 8.3 or later.

## Install the package

```bash
composer require alto/importmap
```

## Verify

```bash
composer show alto/importmap
```

Then encode a one-entry map:

```php
use Alto\ImportMap\ImportMap;

echo json_encode((new ImportMap())->add('app', '/assets/app.js'), JSON_UNESCAPED_SLASHES);
```

```json
{"imports":{"app":"/assets/app.js"}}
```

When this works, continue with [Getting started](getting-started.md).
