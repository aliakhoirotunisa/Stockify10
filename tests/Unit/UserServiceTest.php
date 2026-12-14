<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use App\Models\User;
use App\Services\UserService;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Hash;

class UserServiceTest extends TestCase
{
    protected $userRepository;
    protected $userService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userRepository = Mockery::mock(UserRepository::class);

        $this->userService = new UserService(
            $this->userRepository
        );
    }

    public function test_it_returns_all_users_from_repository()
    {
        $users = collect([
            new User(['name' => 'Admin']),
            new User(['name' => 'Staff']),
        ]);

        $this->userRepository
            ->shouldReceive('getAll')
            ->once()
            ->andReturn($users);

        $result = $this->userService->getAllUsers();

        $this->assertCount(2, $result);
    }

    public function test_it_returns_user_by_id()
    {
        $user = new User(['name' => 'Admin']);

        $this->userRepository
            ->shouldReceive('findById')
            ->with(1)
            ->once()
            ->andReturn($user);

        $result = $this->userService->getUserById(1);

        $this->assertSame($user, $result);
    }

    public function test_it_creates_user_with_hashed_password_and_active_status()
    {
        $data = [
            'name' => 'Staff Uji',
            'email' => 'staffuji@example.com',
            'password' => 'password123',
            'role' => 'staff',
        ];

        $this->userRepository
            ->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($createdData) {
                return Hash::check(
                    'password123',
                    $createdData['password']
                ) && $createdData['is_active'] === true;
            }))
            ->andReturn(new User(['name' => 'Staff Uji']));

        $result = $this->userService->createUser($data);

        $this->assertInstanceOf(User::class, $result);
    }

    public function test_it_updates_user_without_changing_password_when_empty()
    {
        $user = new User([
            'name' => 'Staff Lama',
            'role' => 'staff',
            'is_active' => true,
        ]);

        $data = [
            'name' => 'Staff Baru',
            'role' => 'staff',
        ];

        $this->userRepository
            ->shouldReceive('update')
            ->once()
            ->with($user, Mockery::on(function ($updatedData) {
                return $updatedData['name'] === 'Staff Baru'
                    && $updatedData['is_active'] === true
                    && !array_key_exists('password', $updatedData);
            }))
            ->andReturn($user);

        $result = $this->userService->updateUser($user, $data);

        $this->assertSame($user, $result);
    }

    public function test_it_updates_user_password_when_password_is_provided()
    {
        $user = new User([
            'name' => 'Staff',
            'role' => 'staff',
            'is_active' => true,
        ]);

        $data = [
            'name' => 'Staff',
            'role' => 'staff',
            'password' => 'passwordBaru123',
        ];

        $this->userRepository
            ->shouldReceive('update')
            ->once()
            ->with($user, Mockery::on(function ($updatedData) {
                return Hash::check(
                    'passwordBaru123',
                    $updatedData['password']
                ) && $updatedData['is_active'] === true;
            }))
            ->andReturn($user);

        $result = $this->userService->updateUser($user, $data);

        $this->assertSame($user, $result);
    }

    public function test_it_prevents_removing_the_last_active_admin()
    {
        $admin = new User([
            'name' => 'Admin Utama',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $data = [
            'name' => 'Admin Utama',
            'role' => 'staff',
        ];

        $this->userRepository
            ->shouldReceive('countActiveAdmins')
            ->once()
            ->andReturn(1);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'Admin aktif terakhir tidak dapat dinonaktifkan atau diubah rolenya.'
        );

        $this->userService->updateUser($admin, $data);
    }

    public function test_it_prevents_deleting_the_last_active_admin()
    {
        $admin = new User([
            'name' => 'Admin Utama',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->userRepository
            ->shouldReceive('countActiveAdmins')
            ->once()
            ->andReturn(1);

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage(
            'Admin aktif terakhir tidak dapat dihapus.'
        );

        $this->userService->deleteUser($admin);
    }

    public function test_it_deletes_user_when_user_is_not_last_active_admin()
    {
        $user = new User([
            'name' => 'Staff Uji',
            'role' => 'staff',
            'is_active' => true,
        ]);

        $this->userRepository
            ->shouldReceive('delete')
            ->with($user)
            ->once()
            ->andReturn(true);

        $result = $this->userService->deleteUser($user);

        $this->assertTrue($result);
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }
}
