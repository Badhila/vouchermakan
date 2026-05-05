<?php

use App\Models\Karyawan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    $this->user = User::factory()->create([
        'password' => Hash::make('password123'),
    ]);
    $this->karyawan = Karyawan::factory()->create();
});

test('it requires admin password to update karyawan data', function () {
    $response = $this->actingAs($this->user)
        ->put(route('karyawans.update', $this->karyawan), [
            'nama' => 'Nama Baru',
            'nik' => '12345',
            'rfid' => 'ABCDE',
            'vouchers' => 10,
        ]);

    $response->assertSessionHasErrors(['admin_password']);
    expect($this->karyawan->refresh()->nama)->not->toBe('Nama Baru');
});

test('it fails with incorrect admin password when updating karyawan data', function () {
    $response = $this->actingAs($this->user)
        ->put(route('karyawans.update', $this->karyawan), [
            'nama' => 'Nama Baru',
            'nik' => '12345',
            'rfid' => 'ABCDE',
            'vouchers' => 10,
            'admin_password' => 'wrong-password',
        ]);

    $response->assertSessionHasErrors(['admin_password']);
    expect($this->karyawan->refresh()->nama)->not->toBe('Nama Baru');
});

test('it succeeds with correct admin password when updating karyawan data', function () {
    $response = $this->actingAs($this->user)
        ->put(route('karyawans.update', $this->karyawan), [
            'nama' => 'Nama Baru',
            'nik' => '12345',
            'rfid' => 'ABCDE',
            'vouchers' => 10,
            'admin_password' => 'password123',
        ]);

    $response->assertRedirect(route('karyawans.index'));
    $response->assertSessionHas('success');
    expect($this->karyawan->refresh()->nama)->toBe('Nama Baru');
});

test('it requires admin password to update voucher count', function () {
    $response = $this->actingAs($this->user)
        ->patch(route('karyawans.update-vouchers', $this->karyawan), [
            'vouchers' => 50,
        ]);

    $response->assertSessionHasErrors(['admin_password']);
    expect($this->karyawan->refresh()->vouchers)->not->toBe(50);
});

test('it requires admin password to reset all vouchers', function () {
    $response = $this->actingAs($this->user)
        ->post(route('karyawans.reset-vouchers'));

    $response->assertSessionHasErrors(['admin_password']);
});

test('it requires admin password to delete karyawan', function () {
    $response = $this->actingAs($this->user)
        ->delete(route('karyawans.destroy', $this->karyawan));

    $response->assertSessionHasErrors(['admin_password']);
    expect(Karyawan::find($this->karyawan->id))->not->toBeNull();
});
