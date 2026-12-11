<?php

namespace Tests\Feature;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProdukTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_view_update_and_delete_a_product(): void
    {
        $user = User::factory()->create();
        $kategori = Kategori::create(['nama_kategori' => 'Elektronik']);
        $produk = Produk::create([
            'kategori_id' => $kategori->id,
            'user_id' => $user->id,
            'status' => 0,
            'nama_produk' => 'Headphone',
            'detail' => 'Headphone nirkabel',
            'harga' => 250000,
            'berat' => 300,
            'stok' => 10,
            'foto' => 'headphone.jpg',
        ]);

        $this->actingAs($user)
            ->get(route('backend.produk.index'))
            ->assertOk()
            ->assertSee('Headphone');

        $this->get(route('backend.produk.edit', $produk))
            ->assertOk()
            ->assertSee('Perbaharui');

        $this->put(route('backend.produk.update', $produk), [
            'kategori_id' => $kategori->id,
            'status' => 1,
            'nama_produk' => 'Headphone Baru',
            'detail' => 'Headphone nirkabel terbaru',
            'harga' => 300000,
            'berat' => 320,
            'stok' => 8,
        ])->assertRedirect(route('backend.produk.index'));

        $this->assertDatabaseHas('produk', [
            'id' => $produk->id,
            'status' => 1,
            'nama_produk' => 'Headphone Baru',
        ]);

        $this->get(route('backend.produk.show', $produk))
            ->assertOk()
            ->assertSee('Headphone Baru');

        $this->delete(route('backend.produk.destroy', $produk))
            ->assertRedirect(route('backend.produk.index'));

        $this->assertDatabaseMissing('produk', ['id' => $produk->id]);
    }
}
