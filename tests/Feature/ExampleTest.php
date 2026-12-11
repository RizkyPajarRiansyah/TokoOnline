<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertOk();
    }

    public function test_the_beranda_route_displays_the_homepage(): void
    {
        $this->get(route('backend.beranda'))
            ->assertRedirect(route('backend.login'));
        $this->get(route('backend.login'))
            ->assertOk()
            ->assertSee('Masukkan email');

        $admin = $this->createUser();

        $this->actingAs($admin)
            ->get(route('backend.beranda'))
            ->assertOk()
            ->assertSee('Prian Store Part')
            ->assertSee('Grafik Produk per Kategori')
            ->assertSee('Total Produk')
            ->assertSee('Beranda');
    }

    public function test_an_authenticated_user_can_manage_users(): void
    {
        $admin = $this->createUser();
        $this->actingAs($admin);

        $this->get(route('backend.user.index'))
            ->assertOk()
            ->assertSee('Data User');
        $this->get(route('backend.user.create'))
            ->assertOk()
            ->assertSee('name="name"', false);

        $this->post(route('backend.user.store'), [
            'name' => 'User Baru',
            'email' => 'baru@example.com',
            'hp' => '081234567890',
            'role' => '0',
            'password' => 'Password1!',
            'password_confirmation' => 'Password1!',
        ])->assertRedirect(route('backend.user.index'));

        $user = User::where('email', 'baru@example.com')->firstOrFail();
        $this->assertSame('User Baru', $user->name);
        $this->assertTrue(Hash::check('Password1!', $user->password));
        $this->get(route('backend.user.index'))->assertSee('User Baru');
        $this->get(route('backend.user.edit', $user))->assertOk();

        $this->put(route('backend.user.update', $user), [
            'name' => 'Nama Diperbarui',
            'email' => 'baru@example.com',
            'hp' => '081234567891',
            'role' => '0',
            'status' => '1',
            'password' => '',
        ])->assertRedirect(route('backend.user.index'));

        $this->assertDatabaseHas('user', [
            'id' => $user->id,
            'name' => 'Nama Diperbarui',
        ]);

        $this->delete(route('backend.user.destroy', $user))
            ->assertRedirect(route('backend.user.index'));

        $this->assertDatabaseMissing('user', ['id' => $user->id]);
    }

    public function test_an_authenticated_user_can_update_their_profile_photo(): void
    {
        Storage::fake('public');

        $admin = $this->createUser();

        $this->actingAs($admin)
            ->put(route('backend.user.update', $admin), [
                'name' => 'Admin Toko',
                'email' => 'admin@example.com',
                'foto' => UploadedFile::fake()->create('avatar.jpg', 10, 'image/jpeg'),
            ])
            ->assertRedirect(route('backend.user.index'));

        $admin->refresh();
        $this->assertNotEmpty($admin->foto);
        $this->assertSame('1', (string) $admin->role);
        $this->assertTrue((bool) $admin->status);
        Storage::disk('public')->assertExists('img-user/'.$admin->foto);
    }

    public function test_an_authenticated_user_cannot_delete_their_own_account(): void
    {
        $admin = $this->createUser();

        $this->actingAs($admin)
            ->delete(route('backend.user.destroy', $admin))
            ->assertRedirect(route('backend.user.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('user', ['id' => $admin->id]);
    }

    private function createUser(): User
    {
        return User::create([
            'name' => 'Admin Toko',
            'email' => 'admin@example.com',
            'role' => '1',
            'status' => true,
            'password' => Hash::make('password'),
        ]);
    }
}
