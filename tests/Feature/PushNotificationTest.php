<?php

use App\Models\DeviceGuru;
use App\Models\User;
use App\Services\FonnteService;
use Illuminate\Support\Facades\Http;

function createGuruPushUser(): User
{
    $user = User::factory()->create(['role' => 'guru']);
    $user->guru()->create([
        'nip' => fake()->unique()->numerify('##########'),
        'jenis_kelamin' => 'Laki-laki',
        'nama' => fake()->name(),
        'tempat_lahir' => 'Bandung',
        'tanggal_lahir' => '1990-01-01',
        'alamat' => 'Jl. Sekolah',
        'no_hp' => '08123456789',
    ]);

    return $user;
}

it('saves a valid web push subscription for the signed-in guru', function () {
    $user = createGuruPushUser();
    DeviceGuru::create([
        'guru_id' => $user->guru->id,
        'device_id' => 'guru-device-1',
        'fcm_token' => 'legacy-fcm-token',
    ]);

    $response = $this->actingAs($user)->postJson(route('guru.push-subscription.save'), [
        'device_id' => 'guru-device-1',
        'nama_perangkat' => 'Chrome Android',
        'subscription' => [
            'endpoint' => 'https://push.example.test/subscription/1',
            'keys' => [
                'p256dh' => 'public-key',
                'auth' => 'auth-key',
            ],
            'contentEncoding' => 'aes128gcm',
        ],
    ]);

    $response->assertOk()
        ->assertJsonPath('device_id', 'guru-device-1');

    $this->assertDatabaseHas('device_gurus', [
        'guru_id' => $user->guru->id,
        'device_id' => 'guru-device-1',
        'fcm_token' => null,
    ]);

    expect(DeviceGuru::where('device_id', 'guru-device-1')->first()->push_subscription['endpoint'])
        ->toBe('https://push.example.test/subscription/1');
});

it('rejects malformed web push subscriptions', function () {
    $user = createGuruPushUser();

    $this->actingAs($user)
        ->postJson(route('guru.push-subscription.save'), [
            'subscription' => ['endpoint' => 'not-a-url'],
        ])
        ->assertUnprocessable();

    expect(DeviceGuru::count())->toBe(0);
});

it('sends WhatsApp messages using the configured Fonnte token and normalized number', function () {
    config(['services.fonnte.token' => 'test-token']);
    Http::fake([
        'https://api.fonnte.com/send' => Http::response(['status' => 1], 200),
    ]);

    expect(FonnteService::sendMessage('+62 812-3456-7890', 'Pesan tes'))->toBeTrue();

    Http::assertSent(fn ($request) => $request->url() === 'https://api.fonnte.com/send'
        && $request->hasHeader('Authorization', 'test-token')
        && $request['target'] === '6281234567890'
        && $request['message'] === 'Pesan tes'
    );
});
