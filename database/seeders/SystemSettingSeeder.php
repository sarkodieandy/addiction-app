<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['group' => 'security', 'key' => 'enforce_two_factor_for_super_admins', 'value' => 'true', 'type' => 'boolean', 'is_secret' => false],
            ['group' => 'security', 'key' => 'max_failed_attempts_per_ip', 'value' => '5', 'type' => 'number', 'is_secret' => false],
            ['group' => 'security', 'key' => 'session_timeout_minutes', 'value' => '120', 'type' => 'number', 'is_secret' => false],
            ['group' => 'security', 'key' => 'force_password_reset_days', 'value' => '90', 'type' => 'number', 'is_secret' => false],

            ['group' => 'integrations', 'key' => 'momo_provider', 'value' => 'MTN', 'type' => 'string', 'is_secret' => false],
            ['group' => 'integrations', 'key' => 'momo_api_key', 'value' => null, 'type' => 'string', 'is_secret' => true],
            ['group' => 'integrations', 'key' => 'momo_webhook_secret', 'value' => null, 'type' => 'string', 'is_secret' => true],
            ['group' => 'integrations', 'key' => 'sms_sender_id', 'value' => 'SchoolHub', 'type' => 'string', 'is_secret' => false],
            ['group' => 'integrations', 'key' => 'api_base_url', 'value' => '/api', 'type' => 'string', 'is_secret' => false],

            ['group' => 'academic', 'key' => 'default_grading_scale', 'value' => json_encode(['A' => 80, 'B' => 70, 'C' => 60, 'D' => 50, 'F' => 0]), 'type' => 'json', 'is_secret' => false],
            ['group' => 'academic', 'key' => 'current_academic_year', 'value' => (string) now()->year, 'type' => 'number', 'is_secret' => false],
        ];

        foreach ($defaults as $setting) {
            SystemSetting::updateOrCreate(
                ['group' => $setting['group'], 'key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                    'is_secret' => $setting['is_secret'],
                ]
            );
        }
    }
}
