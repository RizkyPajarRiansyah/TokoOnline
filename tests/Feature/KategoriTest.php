<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_open_category_pages(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama_kategori' => 'Elektronik']);

        $this->actingAs($user)
            ->get(route('backend.kategori.index'))
            ->assertOk()
            ->assertSee('Elektronik');

        $this->get(route('backend.kategori.create'))
            ->assertOk()
            ->assertSee('Nama Kategori');

        $this->get(route('backend.kategori.edit', $kategori))
            ->assertOk()
            ->assertSee('Elektronik');
    }
}
