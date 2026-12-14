<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use App\Models\Attribute;
use App\Services\AttributeService;
use App\Repositories\AttributeRepository;

class AttributeServiceTest extends TestCase
{
    protected $attributeRepository;
    protected $attributeService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->attributeRepository = Mockery::mock(AttributeRepository::class);

        $this->attributeService = new AttributeService(
            $this->attributeRepository
        );
    }

    public function test_it_returns_all_attributes_from_repository()
    {
        $attributes = collect([
            new Attribute(['name' => 'Ukuran']),
            new Attribute(['name' => 'Warna']),
        ]);

        $this->attributeRepository
            ->shouldReceive('getAll')
            ->once()
            ->andReturn($attributes);

        $result = $this->attributeService->getAllAttributes();

        $this->assertCount(2, $result);
    }

    public function test_it_returns_attribute_by_id()
    {
        $attribute = new Attribute(['name' => 'Ukuran']);

        $this->attributeRepository
            ->shouldReceive('findById')
            ->with(1)
            ->once()
            ->andReturn($attribute);

        $result = $this->attributeService->getAttributeById(1);

        $this->assertSame($attribute, $result);
    }

    public function test_it_returns_attribute_by_name()
    {
        $attribute = new Attribute(['name' => 'Warna']);

        $this->attributeRepository
            ->shouldReceive('findByName')
            ->with('Warna')
            ->once()
            ->andReturn($attribute);

        $result = $this->attributeService->getAttributeByName('Warna');

        $this->assertSame($attribute, $result);
    }

    public function test_it_creates_attribute_through_repository()
    {
        $data = ['name' => 'Berat'];

        $attribute = new Attribute($data);

        $this->attributeRepository
            ->shouldReceive('create')
            ->with($data)
            ->once()
            ->andReturn($attribute);

        $result = $this->attributeService->createAttribute($data);

        $this->assertSame($attribute, $result);
    }

    public function test_it_updates_attribute_through_repository()
    {
        $attribute = new Attribute(['name' => 'Ukuran']);
        $data = ['name' => 'Ukuran Produk'];

        $this->attributeRepository
            ->shouldReceive('update')
            ->with($attribute, $data)
            ->once()
            ->andReturn($attribute);

        $result = $this->attributeService->updateAttribute(
            $attribute,
            $data
        );

        $this->assertSame($attribute, $result);
    }

    public function test_it_deletes_attribute_through_repository()
    {
        $attribute = new Attribute(['name' => 'Warna']);

        $this->attributeRepository
            ->shouldReceive('delete')
            ->with($attribute)
            ->once()
            ->andReturn(true);

        $result = $this->attributeService->deleteAttribute($attribute);

        $this->assertTrue($result);
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}
