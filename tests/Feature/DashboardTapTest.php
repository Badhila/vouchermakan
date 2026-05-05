<?php

use App\Models\Karyawan;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->karyawan = Karyawan::factory()->create([
        'rfid' => '1234567890',
        'vouchers' => 5,
        'last_tapped_at' => null,
    ]);
});

test('it can tap rfid successfully', function () {
    $this->withoutMiddleware();
    $this->actingAs($this->user);

    $response = $this->post(route('dashboard.tap'), ['rfid' => '1234567890']);

    $response->assertRedirect();
    $response->assertSessionHas('success', "Hei '{$this->karyawan->nama}', tap kartu berhasil sisa voucher '4'");

    $this->karyawan->refresh();
    expect($this->karyawan->vouchers)->toBe(4);
    expect($this->karyawan->last_tapped_at->isToday())->toBeTrue();
});

test('it cannot tap rfid twice on the same day', function () {
    $this->withoutMiddleware();
    $this->actingAs($this->user);

    // First tap
    $this->post(route('dashboard.tap'), ['rfid' => '1234567890']);

    // Second tap
    $response = $this->post(route('dashboard.tap'), ['rfid' => '1234567890']);

    $response->assertRedirect();
    $response->assertSessionHas('warning', 'Sudah melakukan tap hari ini');

    $this->karyawan->refresh();
    expect($this->karyawan->vouchers)->toBe(4); // Should still be 4
});

test('it shows error for unregistered rfid', function () {
    $this->withoutMiddleware();
    $this->actingAs($this->user);

    $response = $this->post(route('dashboard.tap'), ['rfid' => '9999999999']);

    $response->assertRedirect();
    $response->assertSessionHas('error', 'Kartu tidak terdaftar');
});

test('it shows error when vouchers are empty', function () {
    $this->withoutMiddleware();
    $this->actingAs($this->user);

    $this->karyawan->update(['vouchers' => 0]);

    $response = $this->post(route('dashboard.tap'), ['rfid' => '1234567890']);

    $response->assertRedirect();
    $response->assertSessionHas('error', 'Voucher habis. Sisa voucher: 0');
});
