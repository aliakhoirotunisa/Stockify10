<?php

namespace Tests\Unit;

use Tests\TestCase;
use Mockery;
use App\Models\User;
use App\Services\AuthService;
use App\Services\AuditLogService;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class AuthServiceTest extends TestCase
{
    protected $userRepository;
    protected $auditLogService;
    protected $authService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userRepository = Mockery::mock(UserRepository::class);
        $this->auditLogService = Mockery::mock(AuditLogService::class);

        $this->authService = new AuthService(
            $this->userRepository,
            $this->auditLogService
        );
    }

    protected function tearDown(): void
    {
        Mockery::close();

        parent::tearDown();
    }

    /** @test */
    public function it_finds_google_user_by_email()
    {
        $user = new User(['email' => 'admin@stockify.com']);

        $this->userRepository
            ->shouldReceive('findByEmail')
            ->once()
            ->with('admin@stockify.com')
            ->andReturn($user);

        $result = $this->authService->findGoogleUser(
            'admin@stockify.com'
        );

        $this->assertSame($user, $result);
    }

    /** @test */
    public function it_returns_true_when_account_is_active()
    {
        $user = new User();
        $user->is_active = true;

        $this->assertTrue(
            $this->authService->isAccountActive($user)
        );
    }

    /** @test */
    public function it_returns_false_when_account_is_inactive()
    {
        $user = new User();
        $user->is_active = false;

        $this->assertFalse(
            $this->authService->isAccountActive($user)
        );
    }

    /** @test */
    public function it_logs_in_with_google_and_creates_audit_log()
    {
        $user = new User();
        $user->id = 1;
        $user->is_active = true;

        Auth::shouldReceive('login')
            ->once()
            ->with($user);

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once()
            ->with([
                'user_id' => 1,
                'action' => 'Login',
                'description' => 'Pengguna berhasil login ke Stockify menggunakan Google.',
                'auditable_type' => User::class,
                'auditable_id' => 1,
                'ip_address' => '127.0.0.1',
            ]);

        $result = $this->authService->loginWithGoogle(
            $user,
            '127.0.0.1'
        );

        $this->assertSame($user, $result);
    }

    /** @test */
    public function it_rejects_google_login_when_account_is_inactive()
    {
        $user = new User();
        $user->id = 2;
        $user->is_active = false;

        Auth::shouldReceive('login')
            ->never();

        $this->auditLogService
            ->shouldNotReceive('createLog');

        $this->expectException(RuntimeException::class);

        $this->expectExceptionMessage(
            'Akun Anda sudah dinonaktifkan. Silakan hubungi Admin.'
        );

        $this->authService->loginWithGoogle(
            $user,
            '127.0.0.1'
        );
    }

    /** @test */
    public function it_logs_in_with_valid_credentials()
    {
        $credentials = [
            'email' => 'admin@stockify.com',
            'password' => 'password123',
        ];

        $user = new User();
        $user->id = 1;

        Auth::shouldReceive('attempt')
            ->once()
            ->with([
                'email' => 'admin@stockify.com',
                'password' => 'password123',
                'is_active' => true,
            ])
            ->andReturn(true);

        Auth::shouldReceive('user')
            ->once()
            ->andReturn($user);

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once()
            ->with([
                'user_id' => 1,
                'action' => 'Login',
                'description' => 'Pengguna berhasil login ke sistem Stockify.',
                'auditable_type' => User::class,
                'auditable_id' => 1,
                'ip_address' => '127.0.0.1',
            ]);

        $result = $this->authService->loginWithCredentials(
            $credentials,
            '127.0.0.1'
        );

        $this->assertTrue($result);
    }

    /** @test */
    public function it_rejects_invalid_credentials()
    {
        Auth::shouldReceive('attempt')
            ->once()
            ->andReturn(false);

        $this->auditLogService
            ->shouldNotReceive('createLog');

        $result = $this->authService->loginWithCredentials(
            [
                'email' => 'admin@stockify.com',
                'password' => 'wrong-password',
            ],
            '127.0.0.1'
        );

        $this->assertFalse($result);
    }

    /** @test */
    public function it_logs_out_and_creates_audit_log()
    {
        $user = new User();
        $user->id = 1;

        Auth::shouldReceive('user')
            ->once()
            ->andReturn($user);

        $this->auditLogService
            ->shouldReceive('createLog')
            ->once()
            ->with([
                'user_id' => 1,
                'action' => 'Logout',
                'description' => 'Pengguna berhasil logout dari sistem Stockify.',
                'auditable_type' => User::class,
                'auditable_id' => 1,
                'ip_address' => '127.0.0.1',
            ]);

        Auth::shouldReceive('logout')
            ->once();

        $this->authService->logout('127.0.0.1');

        $this->assertTrue(true);
    }

    /** @test */
    public function it_logs_out_without_creating_audit_log_when_no_user_is_logged_in()
    {
        Auth::shouldReceive('user')
            ->once()
            ->andReturn(null);

        $this->auditLogService
            ->shouldNotReceive('createLog');

        Auth::shouldReceive('logout')
            ->once();

        $this->authService->logout('127.0.0.1');

        $this->assertTrue(true);
    }
}
