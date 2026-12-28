# Errors

Every exception of the package implements `ExceptionInterface`: catch it at
the edge of a request or a command.

```php
use Alto\ImportMap\Exception\ExceptionInterface;
use Alto\ImportMap\ImportMap;

try {
    (new ImportMap())->add('components/', '/assets/components');
} catch (ExceptionInterface $exception) {
    echo $exception->getMessage(), "\n";
}
```

```text
Specifier 'components/' ends with a slash, so the address '/assets/components' must also end with a slash.
```

| Exception | Thrown when |
| --- | --- |
| `InvalidEntryException` | A specifier or scope is empty, or a non-null prefix address lacks a trailing `/` |
| `InvalidArgumentException` | `fromJson()` receives valid JSON whose root is not an object |
| `ResolutionFailedException` | The import is blocked by a `null` entry |
| `SpecifierNotFoundException` | No entry matches, and the specifier is no URL or path |

They live in `Alto\ImportMap\Exception`. `SpecifierNotFoundException`
extends `ResolutionFailedException`: catch the parent to handle both.

PHP exceptions come from the input:

- `fromJson()` throws `JsonException` for invalid JSON.
- `fromFile()` throws `RuntimeException` when the file is missing or
  unreadable.
- `HtmlRenderer::render()` throws `JsonException` when the map holds invalid
  UTF-8.
