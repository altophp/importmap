# Add imports, scopes, and integrity

Each entry of an import map links a specifier, the name your code imports,
to an address, the file the browser loads. `add()` puts an entry in the map
and returns the map:

```php
use Alto\ImportMap\ImportMap;

$map = (new ImportMap())
    ->add('app', '/assets/app.js')
    ->add('components/', '/assets/components/');

echo json_encode($map, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
```

```json
{
    "imports": {
        "app": "/assets/app.js",
        "components/": "/assets/components/"
    }
}
```

`add()` takes these arguments:

- `specifier` (string): the name to import. It throws
  `InvalidEntryException` when empty.
- `address` (string or `null`): the file to load, or `null` to block the
  import.
- `integrity` (string, `null`): the hash of the file, such as
  `sha384-...`.
- `scope` (string, `null`): the URL prefix of the modules this entry applies
  to. An empty scope raises `InvalidEntryException`.

`addEntry()` takes the same values as a `MapEntry` object, and a scope.

## Exact and prefix imports

A specifier that ends with `/` is a prefix: `components/dialog.js` loads
`/assets/components/dialog.js`. A non-null address must end with `/` too, or `add()`
throws `InvalidEntryException`.

Catch `InvalidEntryException` to correct the entry, or use the shared
`ExceptionInterface` to report any package exception at the command boundary.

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

## Scopes

A scope gives other addresses to the modules whose URL starts with its
prefix. Here the admin pages load another version of `ui`:

```php
use Alto\ImportMap\ImportMap;
use Alto\ImportMap\Resolver\NativeResolver;

$map = (new ImportMap())
    ->add('ui', '/assets/ui.js')
    ->add('ui', '/assets/admin-ui.js', scope: '/admin/');

$resolver = new NativeResolver();

echo $resolver->resolve('ui', $map)['url'], "\n";
echo $resolver->resolve('ui', $map, '/admin/dashboard.js')['url'], "\n";
```

```text
/assets/ui.js
/assets/admin-ui.js
```

## Integrity

An integrity hash lets the browser check the file it loads. The map stores
it by address, so every specifier that resolves to that address shares it:

```php
use Alto\ImportMap\ImportMap;
use Alto\ImportMap\Resolver\NativeResolver;

$map = (new ImportMap())->add('app', '/assets/app.js', integrity: 'sha384-oqVuAfXRKap7fdgcCY5uykM6+R9GqQ8K/uxy9rx7HNQlGYl1kPzQho1wx4JwY8wC');

print_r((new NativeResolver())->resolve('app', $map));
```

```text
Array
(
    [url] => /assets/app.js
    [integrity] => sha384-oqVuAfXRKap7fdgcCY5uykM6+R9GqQ8K/uxy9rx7HNQlGYl1kPzQho1wx4JwY8wC
)
```

The package stores the hash you give; it never reads the file to compute or
check it.

## Resolve an import

`NativeResolver::resolve()` takes the specifier, the map, and the URL of the
importing module. It returns an array with the address, `url`, and its
integrity hash, `integrity`, which is `null` when the map has none. It looks
in this order:

1. The scopes whose prefix starts the importing URL, longest first.
2. The top-level imports.
3. The specifier itself, when it is a URL or a path starting with `/`, `./`,
   or `../`.

In each set of entries, an exact match wins over a prefix, and the longest
prefix wins over shorter ones.

## Blocked imports

A `null` address blocks resolution. An exact entry blocks one specifier.
A prefix entry such as `legacy/` blocks imports under that prefix. An exact
mapping still takes precedence over a prefix.

```php
use Alto\ImportMap\Exception\ResolutionFailedException;
use Alto\ImportMap\ImportMap;
use Alto\ImportMap\Resolver\NativeResolver;

$map = (new ImportMap())->add('legacy/', null);

try {
    (new NativeResolver())->resolve('legacy/widget.js', $map);
} catch (ResolutionFailedException $exception) {
    echo $exception->getMessage(), "\n";
}
```

```text
Resolution blocked by null entry for 'legacy/'.
```

## Resolution rules

- A specifier that no entry matches, and that is no URL or path, throws
  `SpecifierNotFoundException`.
- The resolver reads the map only: it fetches nothing, and resolves a
  relative address the way you wrote it, without a document base URL.

`SpecifierNotFoundException` extends `ResolutionFailedException`. Catch
the parent to handle both a blocked import and an unknown specifier.
