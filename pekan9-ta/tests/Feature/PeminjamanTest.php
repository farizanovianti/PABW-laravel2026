<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Buku\Models\Buku;
use Modules\Peminjaman\Models\Pinjam;

beforeEach(function () {
    Storage::fake('public');
    $this->user = User::factory()->create();
    $this->buku = Buku::factory()->create(['judul' => 'Laskar Pelangi']);
});

function dataPinjam(array $override = []): array
{
    return array_merge([
        'nama_peminjam' => 'Budi Santoso',
        'judul_buku' => 'Laskar Pelangi',
        'tanggal_pinjam' => '2026-11-10',
        'tanggal_kembali' => '2026-11-17',
        'status' => 'Dipinjam',
    ], $override);
}

test('loan data is returned as json', function () {
    Pinjam::factory()->count(2)->create();

    $this->actingAs($this->user)->getJson('/peminjaman/data')->assertOk()->assertJsonCount(2);
});

test('user can store a loan with proof file', function () {
    $file = UploadedFile::fake()->image('bukti.png');

    $this->actingAs($this->user)
        ->postJson('/peminjaman', dataPinjam(['bukti' => $file]))
        ->assertOk()
        ->assertJson(['success' => 'Data peminjaman berhasil disimpan.']);

    $pinjam = Pinjam::firstOrFail();
    expect($pinjam->nama_bukti)->toBe('bukti.png');
    Storage::disk('public')->assertExists($pinjam->bukti);
});

test('invalid loan returns 422 and rejects zip files', function () {
    $this->actingAs($this->user)->postJson('/peminjaman', [])
        ->assertStatus(422)
        ->assertJsonValidationErrors(['nama_peminjam', 'judul_buku', 'tanggal_pinjam', 'tanggal_kembali', 'bukti']);

    $zip = UploadedFile::fake()->create('bukti.zip', 100, 'application/zip');

    $this->actingAs($this->user)->postJson('/peminjaman', dataPinjam(['bukti' => $zip]))
        ->assertStatus(422)
        ->assertJsonValidationErrors('bukti');
});

test('updating with a new proof replaces the old file', function () {
    $this->actingAs($this->user)->postJson('/peminjaman', dataPinjam(['bukti' => UploadedFile::fake()->image('lama.png')]));
    $pinjam = Pinjam::firstOrFail();
    $oldPath = $pinjam->bukti;

    $this->actingAs($this->user)
        ->postJson("/peminjaman/{$pinjam->id}", dataPinjam([
            'status' => 'Dikembalikan',
            'bukti' => UploadedFile::fake()->create('baru.pdf', 100, 'application/pdf'),
            '_method' => 'PUT',
        ]))
        ->assertOk();

    $pinjam->refresh();
    expect($pinjam->status)->toBe('Dikembalikan');
    Storage::disk('public')->assertMissing($oldPath);
    Storage::disk('public')->assertExists($pinjam->bukti);
});

test('deleting a loan also deletes its proof file', function () {
    $this->actingAs($this->user)->postJson('/peminjaman', dataPinjam(['bukti' => UploadedFile::fake()->image('bukti.png')]));
    $pinjam = Pinjam::firstOrFail();

    $this->actingAs($this->user)->deleteJson("/peminjaman/{$pinjam->id}")->assertOk();

    $this->assertModelMissing($pinjam);
    Storage::disk('public')->assertMissing($pinjam->bukti);
});

test('editing a missing loan returns 404', function () {
    $this->actingAs($this->user)->getJson('/peminjaman/999/edit')->assertNotFound();
});
