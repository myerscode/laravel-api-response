# Building responses

`respond()` (alias `api()`) returns a new `Myerscode\Laravel\ApiResponse\Builder`. The builder implements Laravel's `Responsable`, so a controller can return it directly.

```php
function store()
{
    return respond()->status(201)->data(['name' => 'Foo Bar'])->message('Record Created!');
}
```

```json
{
    "status": 201,
    "data": { "name": "Foo Bar" },
    "meta": [],
    "messages": ["Record Created!"]
}
```

## Methods

| Method | Effect |
|---|---|
| `status(int $status)` | sets the envelope `status` and the HTTP status code (default `200`) |
| `data(array $data)` | replaces `data` |
| `meta(array $meta)` | replaces `meta` |
| `message(string $message)` | appends one entry to `messages` |
| `messages(array $messages)` | replaces `messages` |
| `header(string $key, string $value)` | sets one response header |
| `headers(array $headers)` | replaces all headers; empty values are dropped |
| `with(...)` | sets several properties at once, see below |
| `body()` | returns the [`Body`](response-body.md) |
| `fresh()` | resets the body to its defaults |
| `respond()` | returns the `JsonResponse` |

## Setting several properties with `with()`

`with()` takes named arguments. Only the ones you pass are applied.

```php
return respond()->with(
    status: 201,
    message: 'Record Created!',
    data: ['name' => 'Foo Bar'],
    meta: ['page' => 1],
    headers: ['X-Request-Id' => 'abc123'],
);
```

`message` appends, like `message()`. The other arguments replace the current value. `with()` chains with the other methods:

```php
return respond()
    ->with(status: 200, data: ['name' => 'Foo Bar'])
    ->message('Extra info');
```

## Without the helper

```php
use Myerscode\Laravel\ApiResponse\Builder;

$builder = new Builder();
$builder->status(201)->data(['name' => 'Foo Bar'])->message('Record Created!');

return $builder;
```

Call `respond()` on the builder when you need the `JsonResponse` itself, for example to add it to a middleware pipeline.
