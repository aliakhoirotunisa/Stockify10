<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\Category;
use App\Services\CategoryService;
use App\Repositories\CategoryRepository;

class CategoryServiceTest extends TestCase
{
    private function createCategoryService($repository): CategoryService
    {
        return new CategoryService($repository);
    }

    /**
     * Menguji pengambilan seluruh kategori.
     */
    public function test_it_returns_all_categories_from_repository(): void
    {
        $expectedCategories = collect([
            (object) ['id' => 1, 'name' => 'Atasan'],
            (object) ['id' => 2, 'name' => 'ATK'],
        ]);

        $repository = $this->createMock(CategoryRepository::class);

        $repository->expects($this->once())
            ->method('getAll')
            ->willReturn($expectedCategories);

        $service = $this->createCategoryService($repository);

        $result = $service->getAllCategories();

        $this->assertSame($expectedCategories, $result);
        $this->assertCount(2, $result);
    }

    /**
     * Menguji pengambilan kategori berdasarkan ID.
     */
    public function test_it_returns_category_by_id_from_repository(): void
    {
        $expectedCategory = new Category();
        $expectedCategory->id = 1;
        $expectedCategory->name = 'Atasan';

        $repository = $this->createMock(CategoryRepository::class);

        $repository->expects($this->once())
            ->method('findById')
            ->with(1)
            ->willReturn($expectedCategory);

        $service = $this->createCategoryService($repository);

        $result = $service->getCategoryById(1);

        $this->assertSame($expectedCategory, $result);
        $this->assertEquals(1, $result->id);
        $this->assertEquals('Atasan', $result->name);
    }

    /**
     * Menguji proses tambah kategori.
     */
    public function test_it_creates_category_through_repository(): void
    {
        $data = [
            'name' => 'Elektronik',
            'description' => 'Kategori barang elektronik',
        ];

        $expectedCategory = new Category();
        $expectedCategory->id = 3;
        $expectedCategory->name = 'Elektronik';

        $repository = $this->createMock(CategoryRepository::class);

        $repository->expects($this->once())
            ->method('create')
            ->with($data)
            ->willReturn($expectedCategory);

        $service = $this->createCategoryService($repository);

        $result = $service->createCategory($data);

        $this->assertSame($expectedCategory, $result);
        $this->assertEquals('Elektronik', $result->name);
    }

    /**
     * Menguji proses edit kategori.
     */
    public function test_it_updates_category_through_repository(): void
    {
        $category = new Category();
        $category->id = 1;
        $category->name = 'Atasan';

        $data = [
            'name' => 'Pakaian',
            'description' => 'Kategori pakaian',
        ];

        $repository = $this->createMock(CategoryRepository::class);

        $repository->expects($this->once())
            ->method('update')
            ->with($category, $data)
            ->willReturnCallback(function ($updatedCategory, $updatedData) {
                $updatedCategory->name = $updatedData['name'];

                return $updatedCategory;
            });

        $service = $this->createCategoryService($repository);

        $result = $service->updateCategory($category, $data);

        $this->assertSame($category, $result);
        $this->assertEquals('Pakaian', $result->name);
    }

    /**
     * Menguji proses hapus kategori.
     */
    public function test_it_deletes_category_through_repository(): void
    {
        $category = new Category();
        $category->id = 1;
        $category->name = 'Atasan';

        $repository = $this->createMock(CategoryRepository::class);

        $repository->expects($this->once())
            ->method('delete')
            ->with($category)
            ->willReturn(true);

        $service = $this->createCategoryService($repository);

        $result = $service->deleteCategory($category);

        $this->assertTrue($result);
    }
}
