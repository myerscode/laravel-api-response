# Response body

Every response has the same four keys, in this order:

| Key | Type | Default |
|---|---|---|
| `status` | int | `200` |
| `data` | array | `[]` |
| `meta` | array | `[]` |
| `messages` | array of strings | `[]` |

Empty `data` and `meta` serialize as `[]`, not `{}`.

## The `Body` class

`Myerscode\Laravel\ApiResponse\Body` holds the envelope. Get it from a builder with `body()`, or create one directly:

```php
use Myerscode\Laravel\ApiResponse\Body;

$body = new Body(
    data: collect(['name' => 'Foo Bar']),
    meta: ['page' => 1],
    messages: ['Record Created!'],
    status: 201,
);

$body->toArray();
$body->toJson();
```

The constructor and the `setData()`, `setMeta()` and `setMessages()` methods accept an array or a `Collection`; collections are converted to arrays. `Body` implements `Arrayable` and `Jsonable`. `toJson()` throws `JsonEncodingException` if the body cannot be encoded.

| Method | Purpose |
|---|---|
| `getStatus()`, `getData()`, `getMeta()`, `getMessages()` | read a key |
| `setStatus()`, `setData()`, `setMeta()`, `setMessages()` | replace a key |
| `addMessage(string $message)` | append a message |
