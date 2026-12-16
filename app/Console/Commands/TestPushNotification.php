<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Guru;
use App\Services\PushNotificationService;

class TestPushNotification extends Command
{
    protected $signature = 'push:test {guru_id} {--channel=all}';

    protected $description = 'Testing push notification guru melalui WebPush atau FCM';

    public function handle(): int
    {
        $guru = Guru::find($this->argument('guru_id'));

        if (!$guru) {
            $this->error('Guru tidak ditemukan.');
            return self::FAILURE;
        }

        $devices = $guru->device()->get();

        if ($devices->isEmpty()) {
            $this->error('Guru belum memiliki device terdaftar.');
            return self::FAILURE;
        }

        $channel = $this->option('channel');
        $success = 0;
        $failed = 0;
        $tested = 0;

        $this->info("Testing push notification: {$guru->nama}");
        $this->info("Total device: {$devices->count()}");
        $this->newLine();

        foreach ($devices as $device) {

            // TEST WEB PUSH
            if (in_array($channel, ['all', 'webpush'])) {
                $subscription = $device->push_subscription;

                if (is_string($subscription)) {
                    $subscription = json_decode($subscription, true);
                } elseif (is_object($subscription)) {
                    $subscription = (array) $subscription;
                }

                if (is_array($subscription) && !empty($subscription['endpoint'])) {
                    $tested++;

                    $result = PushNotificationService::sendToUser(
                        $subscription,
                        'Test Web Push Berhasil 🚀',
                        'Ini adalah notifikasi percobaan dari sistem absensi.',
                        url('/guru/absensi')
                    );

                    if ($result) {
                        $success++;
                        $this->info("✓ WebPush berhasil: Device ID {$device->id}");
                    } else {
                        $failed++;
                        $this->error("✗ WebPush gagal: Device ID {$device->id}");
                    }
                } else {
                    $this->warn("! Tidak ada subscription WebPush: Device ID {$device->id}");
                }
            }

            // TEST FCM
            if (in_array($channel, ['all', 'fcm'])) {
                if (!empty($device->fcm_token)) {
                    $tested++;

                    $result = PushNotificationService::sendToUser(
                        $device->fcm_token,
                        'Test FCM Berhasil 🚀',
                        'Ini adalah notifikasi percobaan Firebase dari sistem absensi.',
                        url('/guru/absensi')
                    );

                    if ($result) {
                        $success++;
                        $this->info("✓ FCM berhasil: Device ID {$device->id}");
                    } else {
                        $failed++;
                        $this->error("✗ FCM gagal: Device ID {$device->id}");
                    }
                } else {
                    $this->warn("! Tidak ada FCM token: Device ID {$device->id}");
                }
            }
        }

        $this->newLine();
        $this->info('========== HASIL TEST ==========');
        $this->line("Total pengiriman : {$tested}");
        $this->info("Berhasil         : {$success}");
        $this->error("Gagal            : {$failed}");

        if ($tested === 0) {
            $this->warn('Tidak ada target notifikasi yang dapat diuji.');
            return self::FAILURE;
        }

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}