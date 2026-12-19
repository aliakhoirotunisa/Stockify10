<?php

namespace Tests\Feature;

use Tests\TestCase;
use Mockery;
use App\Models\User;
use App\Services\AuthService;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Contracts\User as SocialiteUser;

class GoogleAuthTest extends TestCase
{
    /**
     * Membuat mock provider Google dan pengguna Google.
     */
    protected function mockGoogleUser($email)
    {
        $googleUser = Mockery::mock(SocialiteUser::class);

        $googleUser
            ->shouldReceive('getEmail')
            ->once()
            ->andReturn($email);

        $provider = Mockery::mock(Provider::class);

        $provider
            ->shouldReceive('user')
            ->once()
            ->andReturn($googleUser);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);
    }

    /** @test */
    public function it_rejects_google_email_that_is_not_registered()
    {
        $this->mockGoogleUser('unknown@gmail.com');

        $authService = Mockery::mock(AuthService::class);

        $authService
            ->shouldReceive('findGoogleUser')
            ->once()
            ->with('unknown@gmail.com')
            ->andReturn(null);

        $authService->shouldNotReceive('isAccountActive');
        $authService->shouldNotReceive('loginWithGoogle');

        $this->instance(AuthService::class, $authService);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/login');

        $response->assertSessionHasErrors([
            'email' => 'Email Google belum terdaftar di Stockify. Hubungi Admin.',
        ]);
    }

    /** @test */
    public function it_rejects_google_login_when_stockify_account_is_inactive()
    {
        $this->mockGoogleUser('inactive@gmail.com');

        $user = new User();
        $user->id = 2;
        $user->is_active = false;

        $authService = Mockery::mock(AuthService::class);

        $authService
            ->shouldReceive('findGoogleUser')
            ->once()
            ->with('inactive@gmail.com')
            ->andReturn($user);

        $authService
            ->shouldReceive('isAccountActive')
            ->once()
            ->with($user)
            ->andReturn(false);

        $authService->shouldNotReceive('loginWithGoogle');

        $this->instance(AuthService::class, $authService);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/login');

        $response->assertSessionHasErrors([
            'email' => 'Akun Stockify Anda sedang tidak aktif.',
        ]);
    }

    /** @test */
    public function it_logs_in_registered_active_google_user()
    {
        $this->mockGoogleUser('admin@stockify.com');

        $user = new User();
        $user->id = 1;
        $user->is_active = true;

        $authService = Mockery::mock(AuthService::class);

        $authService
            ->shouldReceive('findGoogleUser')
            ->once()
            ->with('admin@stockify.com')
            ->andReturn($user);

        $authService
            ->shouldReceive('isAccountActive')
            ->once()
            ->with($user)
            ->andReturn(true);

        $authService
            ->shouldReceive('loginWithGoogle')
            ->once()
            ->with($user, Mockery::type('string'));

        $this->instance(AuthService::class, $authService);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/dashboard');
    }

    /** @test */
    public function it_redirects_to_login_when_google_authentication_fails()
    {
        $provider = Mockery::mock(Provider::class);

        $provider
            ->shouldReceive('user')
            ->once()
            ->andThrow(new \RuntimeException('Google authentication failed.'));

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($provider);

        $authService = Mockery::mock(AuthService::class);

        $authService->shouldNotReceive('findGoogleUser');
        $authService->shouldNotReceive('loginWithGoogle');

        $this->instance(AuthService::class, $authService);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect('/login');

        $response->assertSessionHasErrors([
            'email' => 'Login Google gagal. Silakan coba kembali.',
        ]);
    }
}
