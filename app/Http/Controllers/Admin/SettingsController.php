<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Friendly metadata for well-known settings keys.
     * label: human-readable name
     * help: short description shown in UI
     * type: preferred input type (overrides DB value_type for UX only)
     * unit: optional unit label for numeric inputs
     * group: suggested grouping label
     */
    protected array $meta = [
        'idle_timeout_seconds' => [
            'label' => 'Idle Timeout',
            'help' => 'Seconds of inactivity before the first alert is shown.',
            'type' => 'integer',
            'unit' => 'seconds',
            'group' => 'Inactivity',
        ],
        'enable_inactivity_monitoring' => [
            'label' => 'Inactivity Monitoring',
            'help' => 'Enable or disable inactivity monitoring for users.',
            'type' => 'boolean',
            'group' => 'Inactivity',
        ],
        'activity_retention_days' => [
            'label' => 'Activity Log Retention',
            'help' => 'Number of days to keep activity logs before cleanup.',
            'type' => 'integer',
            'unit' => 'days',
            'group' => 'Logging',
        ],
    ];

    public function index(Request $request): View
    {
        $group = $request->query('group');
        $query = Setting::query()->orderBy('group')->orderBy('key');
        if ($group) {
            $query->where('group', $group);
        }
        $settings = $query->paginate(20);
        $groups = Setting::select('group')->whereNotNull('group')->distinct()->pluck('group');

        // Attach friendly meta for rendering
        $meta = $this->meta;

        return view('admin.settings.index', compact('settings', 'groups', 'group', 'meta'));
    }

    public function edit(Setting $setting): View
    {
        $meta = $this->meta[$setting->key] ?? null;
        return view('admin.settings.edit', compact('setting', 'meta'));
    }

    public function update(Request $request, Setting $setting): RedirectResponse
    {
        $validated = $request->validate([
            'value' => ['nullable', 'string'],
            'value_type' => ['required', 'in:string,integer,boolean,json'],
            'description' => ['nullable', 'string'],
            'is_public' => ['sometimes', 'boolean'],
        ]);

        // Normalize boolean checkbox
        if ($validated['value_type'] === 'boolean') {
            $validated['value'] = $request->has('value_boolean') ? '1' : '0';
        }

        $setting->fill($validated);
        $setting->save();

        // Clear cache for this key and public settings
        \Cache::forget('setting_' . $setting->key);
        \Cache::forget('public_settings');

        return redirect()->route('admin.settings.index')->with('status', 'Setting updated');
    }
}


