<?php

use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

test('guest is redirected to login from module pages', function () {
    $this->get('/buku')->assertRedirect(route('login'));
    $this->get('/peminjaman')->assertRedirect(route('login'));
    $this->get('/admin/users')->assertRedirect(route('login'));
});

test('registered user always gets the user role', function () {
    $this->post('/register', [
        'name' => 'Anggota',
        'email' => 'anggota@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'admin',
    ])->assertRedirect(route('dashboard', absolute: false));

    expect(User::where('email', 'anggota@example.com')->first()->isAdmin())->toBeFalse();
});

test('user cannot open admin pages', function () {
    $this->actingAs(User::factory()->create())->get('/admin/users')->assertForbidden();
});

test('admin can view, create, update and delete users', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->get('/admin/users')
        ->assertInertia(fn (Assert $page) => $page->component('UserManagement::index', false));

    $this->actingAs($admin)->post('/admin/users', [
        'name' => 'Petugas Baru',
        'email' => 'petugas@example.com',
        'role' => 'admin',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect('/admin/users');

    $petugas = User::where('email', 'petugas@example.com')->firstOrFail();

    $this->actingAs($admin)->put("/admin/users/{$petugas->id}", [
        'name' => 'Petugas Diubah',
        'email' => 'petugas@example.com',
        'role' => 'user',
    ])->assertRedirect('/admin/users');

    expect($petugas->fresh()->name)->toBe('Petugas Diubah');

    $this->actingAs($admin)->delete("/admin/users/{$petugas->id}")->assertRedirect('/admin/users');
    $this->assertModelMissing($petugas);
});

test('admin cannot delete or demote their own account', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->delete("/admin/users/{$admin->id}");
    $this->assertModelExists($admin);

    $this->actingAs($admin)->put("/admin/users/{$admin->id}", [
        'name' => $admin->name,
        'email' => $admin->email,
        'role' => 'user',
    ])->assertSessionHasErrors('role');
});
