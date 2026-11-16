<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;
use Modules\Buku\Models\Buku;

test('user can view the book list but cannot manage books', function () {
    $user = User::factory()->create();
    $buku = Buku::factory()->create();

    $this->actingAs($user)->get('/buku')
        ->assertInertia(fn (Assert $page) => $page->component('Buku::index', false)->has('bukus.data', 1));

    $this->actingAs($user)->get('/buku/create')->assertForbidden();
    $this->actingAs($user)->delete("/buku/{$buku->id}")->assertForbidden();
});

test('book list supports search and pagination', function () {
    $user = User::factory()->create();
    Buku::factory()->count(7)->create();
    Buku::factory()->create(['judul' => 'Laskar Pelangi']);

    $this->actingAs($user)->get('/buku')
        ->assertInertia(fn (Assert $page) => $page->has('bukus.data', 5)->where('bukus.total', 8));

    $this->actingAs($user)->get('/buku?search=Laskar')
        ->assertInertia(fn (Assert $page) => $page->has('bukus.data', 1)->where('bukus.data.0.judul', 'Laskar Pelangi'));
});

test('admin can create, update and delete books', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post('/buku', [
        'judul' => 'Bumi Manusia',
        'penulis' => 'Pramoedya Ananta Toer',
        'penerbit' => 'Hasta Mitra',
        'tahun_terbit' => 1980,
        'stok' => 3,
    ])->assertRedirect('/buku');

    $buku = Buku::where('judul', 'Bumi Manusia')->firstOrFail();

    $this->actingAs($admin)->put("/buku/{$buku->id}", [
        'judul' => 'Bumi Manusia',
        'penulis' => 'Pramoedya Ananta Toer',
        'penerbit' => 'Lentera Dipantara',
        'tahun_terbit' => 2005,
        'stok' => 5,
    ])->assertRedirect('/buku');

    expect($buku->fresh()->stok)->toBe(5);

    $this->actingAs($admin)->delete("/buku/{$buku->id}")->assertRedirect('/buku');
    $this->assertModelMissing($buku);
});

test('book form is validated', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->post('/buku', [])
        ->assertSessionHasErrors(['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok']);
});
