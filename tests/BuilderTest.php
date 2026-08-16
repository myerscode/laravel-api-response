<?php

declare(strict_types=1);

namespace Tests;

use Illuminate\Testing\TestResponse;
use Iterator;
use PHPUnit\Framework\Attributes\DataProvider;

final class BuilderTest extends TestCase
{
    public static function provider(): Iterator
    {
        yield [200, [], [], []];
    }

    public function testAddingHeaderToResponse(): void
    {
        $testResponse = new TestResponse(api()->header('foo', 'bar')->respond());

        $testResponse->assertHeader('foo');
    }

    public function testAddingMultipleHeaderToResponse(): void
    {
        $testResponse = new TestResponse(api()->headers(['foo' => 'bar', 'hello' => 'world', 'invalid header'])->respond());

        $testResponse->assertHeader('foo');
        $testResponse->assertHeader('hello');
        $testResponse->assertHeaderMissing('invalid header');
    }

    public function testAddMessageToResponse(): void
    {
        $builder = api()->message('Hello World');

        $this->assertEquals(['Hello World'], $builder->body()->getMessages());
    }


    #[DataProvider('provider')]
    public function testResponsePropertiesAreSet(int $status, array $data, array $messages, array $meta): void
    {
        $builder = api()->status($status)->data($data)->messages($messages)->meta($meta);

        $this->assertEquals($status, $builder->body()->getStatus());
        $this->assertEquals($data, $builder->body()->getData());
        $this->assertEquals($messages, $builder->body()->getMessages());
        $this->assertEquals($meta, $builder->body()->getMeta());
    }

    public function testWithCanBeChained(): void
    {
        $builder = api()
            ->with(status: 200, data: ['id' => 1])
            ->message('Extra message');

        $this->assertEquals(200, $builder->body()->getStatus());
        $this->assertEquals(['id' => 1], $builder->body()->getData());
        $this->assertEquals(['Extra message'], $builder->body()->getMessages());
    }

    public function testWithDoesNotOverrideUnsetProperties(): void
    {
        $builder = api()
            ->status(201)
            ->data(['existing' => 'data'])
            ->with(message: 'Hello');

        $this->assertEquals(201, $builder->body()->getStatus());
        $this->assertEquals(['existing' => 'data'], $builder->body()->getData());
        $this->assertEquals(['Hello'], $builder->body()->getMessages());
    }

    public function testWithSetsAllProperties(): void
    {
        $builder = api()->with(
            status: 201,
            message: 'Created',
            data: ['name' => 'Foo'],
            meta: ['page' => 1],
            headers: ['X-Custom' => 'value'],
        );

        $this->assertEquals(201, $builder->body()->getStatus());
        $this->assertEquals(['name' => 'Foo'], $builder->body()->getData());
        $this->assertEquals(['Created'], $builder->body()->getMessages());
        $this->assertEquals(['page' => 1], $builder->body()->getMeta());

        $testResponse = new TestResponse($builder->respond());
        $testResponse->assertHeader('X-Custom', 'value');
    }

    public function testWithSetsOnlyProvidedProperties(): void
    {
        $builder = api()->with(status: 404, message: 'Not Found');

        $this->assertEquals(404, $builder->body()->getStatus());
        $this->assertEquals(['Not Found'], $builder->body()->getMessages());
        $this->assertEquals([], $builder->body()->getData());
        $this->assertEquals([], $builder->body()->getMeta());
    }
}
