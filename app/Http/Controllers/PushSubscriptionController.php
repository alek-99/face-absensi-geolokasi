<?php

namespace App\Http\Controllers;

use App\Models\DeviceGuru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class PushSubscriptionController extends Controller
{
    /**
     * Simpan FCM token dan/atau Web Push subscription untuk perangkat guru.
     */
    public function save(Request $request)
    {
        $user = Auth::user();

        if (!$user || !method_exists($user, 'guru') || !$user->guru) {
            return response()->json([
                'message' => 'Unauthorized: Akun ini tidak terikat dengan data Guru.',
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'subscription' => ['nullable', 'array', 'required_without:fcm_token'],
            'subscription.endpoint' => ['required_with:subscription', 'url', 'max:2048'],
            'subscription.keys' => ['required_with:subscription', 'array'],
            'subscription.keys.p256dh' => ['required_with:subscription', 'string', 'max:512'],
            'subscription.keys.auth' => ['required_with:subscription', 'string', 'max:512'],
            'subscription.contentEncoding' => ['nullable', 'string', 'in:aesgcm,aes128gcm'],
            'fcm_token' => ['nullable', 'string', 'max:4096', 'required_without:subscription'],
            'device_id' => ['nullable', 'string', 'max:255'],
            'nama_perangkat' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Data registrasi push tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();
        $guruId = $user->guru->id;
        $deviceId = $data['device_id'] ?? (string) Str::uuid();

        $values = [];

        if (array_key_exists('nama_perangkat', $data)) {
            $values['nama_perangkat'] = $data['nama_perangkat'];
        }

        if (array_key_exists('subscription', $data) && $data['subscription'] !== null) {
            $values['push_subscription'] = $data['subscription'];
        }

        // Jangan mengosongkan token lama hanya karena request berikutnya
        // hanya memperbarui Web Push subscription.
        if (array_key_exists('fcm_token', $data) && $data['fcm_token'] !== null) {
            $values['fcm_token'] = $data['fcm_token'];
        }

        Log::info('Registrasi perangkat push diterima', [
            'guru_id' => $guruId,
            'device_id' => $deviceId,
            'fcm_token_received' => !empty($data['fcm_token']),
            'fcm_token_length' => strlen($data['fcm_token'] ?? ''),
            'subscription_received' => !empty($data['subscription']),
        ]);

        $device = DeviceGuru::updateOrCreate(
            [
                'guru_id' => $guruId,
                'device_id' => $deviceId,
            ],
            $values
        );

        $device->refresh();

        Log::info('Registrasi perangkat push tersimpan', [
            'guru_id' => $guruId,
            'device_id' => $device->device_id,
            'fcm_token_saved' => !empty($device->fcm_token),
            'fcm_token_length' => strlen($device->fcm_token ?? ''),
            'subscription_saved' => !empty($device->push_subscription),
        ]);

        return response()->json([
            'message' => 'Registrasi notifikasi push berhasil.',
            'device_id' => $device->device_id,
            'fcm_token_saved' => !empty($device->fcm_token),
            'subscription_saved' => !empty($device->push_subscription),
        ]);
    }
}
