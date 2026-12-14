<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_home_renders_anonymously(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Academic Early Warning System');
        $response->assertDontSee('Dimas Saputra');
        $response->assertDontSee('2511302');
    }

    public function test_users_can_login_with_email_or_nim_and_redirect_by_role(): void
    {
        $this->post('/login', [
            'login' => 'admin@upi.edu',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post('/logout')->assertRedirect(route('guest.home'));

        $this->post('/login', [
            'login' => '2511362',
            'password' => 'password123',
        ])->assertRedirect(route('mahasiswa.dashboard'));
    }

    public function test_inactive_user_cannot_login(): void
    {
        $student = User::where('email', 'tuska@upi.edu')->firstOrFail();
        $student->update(['is_active' => false]);

        $response = $this->post('/login', [
            'login' => 'tuska@upi.edu',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_cross_role_access_returns_403(): void
    {
        $mahasiswa = User::where('email', 'tuska@upi.edu')->firstOrFail();
        $pengampu = User::where('email', 'pengampu1@upi.edu')->firstOrFail();
        $wali = User::where('email', 'dosenwali1@upi.edu')->firstOrFail();

        $this->actingAs($mahasiswa)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($mahasiswa)->get(route('wali.dashboard'))->assertStatus(403);
        $this->actingAs($pengampu)->get(route('wali.dashboard'))->assertStatus(403);
        $this->actingAs($wali)->get(route('pengampu.dashboard'))->assertStatus(403);
    }

    public function test_authenticated_user_can_update_profile(): void
    {
        $user = User::where('email', 'tuska@upi.edu')->firstOrFail();

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'Tuska Pratama S.',
            'email' => 'tuska@upi.edu',
            'phone' => '081299998888',
        ])->assertRedirect(route('profile.edit'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Tuska Pratama S.',
            'phone' => '081299998888',
        ]);
    }
}
