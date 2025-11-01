<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Setting;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'key' => 'idle_timeout_seconds',
                'value' => '5',
                'value_type' => 'integer',
                'group' => 'inactivity',
                'description' => 'Idle timeout in seconds before showing alert (default: 5)',
                'is_public' => true,
            ],
            [
                'key' => 'enable_inactivity_monitoring',
                'value' => 'true',
                'value_type' => 'boolean',
                'group' => 'monitoring',
                'description' => 'Enable/disable inactivity monitoring',
                'is_public' => false,
            ],
            [
                'key' => 'enable_penalty_system',
                'value' => 'true',
                'value_type' => 'boolean',
                'group' => 'inactivity',
                'description' => 'Enable/disable penalty system for third idle timeout',
                'is_public' => false,
            ],
            [
                'key' => 'activity_log_retention_days',
                'value' => '365',
                'value_type' => 'integer',
                'group' => 'logging',
                'description' => 'Number of days to keep activity logs',
                'is_public' => false,
            ],
            [
                'key' => 'max_file_upload_size_mb',
                'value' => '10',
                'value_type' => 'integer',
                'group' => 'files',
                'description' => 'Maximum file upload size in megabytes',
                'is_public' => false,
            ],
            [
                'key' => 'allowed_file_types',
                'value' => '["jpg","jpeg","png","gif","pdf","doc","docx","txt"]',
                'value_type' => 'json',
                'group' => 'files',
                'description' => 'Allowed file types for upload',
                'is_public' => false,
            ],
            [
                'key' => 'dashboard_items_per_page',
                'value' => '25',
                'value_type' => 'integer',
                'group' => 'general',
                'description' => 'Number of items to display per page in dashboard tables',
                'is_public' => false,
            ],
            [
                'key' => 'app_name',
                'value' => '3Hand Task',
                'value_type' => 'string',
                'group' => 'general',
                'description' => 'Application name',
                'is_public' => true,
            ],
        ];

        foreach ($settings as $setting) {
            Setting::updateOrCreate(
                ['key' => $setting['key']],
                [
                    'value' => $setting['value'],
                    'value_type' => $setting['value_type'],
                    'group' => $setting['group'] ?? null,
                    'description' => $setting['description'] ?? null,
                    'is_public' => $setting['is_public'] ?? false,
                ]
            );
        }
    }
}
