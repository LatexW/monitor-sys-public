<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Request;
use Jenssegers\Agent\Agent;

class ActivityLogger
{
    protected Agent $agent;

    public function __construct()
    {
        $this->agent = new Agent();
    }

    public function log(string $action, $user = null, $model = null, ?string $description = null, array $properties = []): ActivityLog
    {
        $data = [
            'user_id' => $user?->id ?? auth()->id(),
            'action' => $action,
            'description' => $description ?? $this->generateDescription($action, $model),
            'ip_address' => Request::ip(),
            'user_agent' => (string) Request::userAgent(),
            'device_type' => $this->agent->isDesktop() ? 'desktop' : ($this->agent->isMobile() ? 'mobile' : 'tablet'),
            'browser_name' => (string) $this->agent->browser(),
            'browser_version' => (string) $this->agent->version($this->agent->browser()),
            'platform' => (string) $this->agent->platform(),
            'properties' => array_merge($properties, [
                'route' => Request::path(),
                'method' => Request::method(),
            ]),
        ];

        if ($model) {
            $data['model_type'] = get_class($model);
            $data['model_id'] = $model->id ?? null;
        }

        return ActivityLog::create($data);
    }

    public function logCrudOperation(string $action, $model, array $oldValues = [], array $newValues = []): ActivityLog
    {
        return $this->log($action, auth()->user(), $model, null, [
            'old_values' => $oldValues,
            'new_values' => $newValues,
        ]);
    }

    public function logLogin($user): ActivityLog
    {
        return $this->log('login', $user);
    }

    public function logLogout($user): ActivityLog
    {
        return $this->log('logout', $user);
    }

    public function logUpload($model = null, array $extra = []): ActivityLog
    {
        return $this->log('upload', auth()->user(), $model, null, $extra);
    }

    public function logDownload($model = null, array $extra = []): ActivityLog
    {
        return $this->log('download', auth()->user(), $model, null, $extra);
    }

    public function logApproval($model = null, array $extra = []): ActivityLog
    {
        return $this->log('approve', auth()->user(), $model, null, $extra);
    }

    protected function generateDescription(string $action, $model = null): string
    {
        $modelName = $model ? class_basename($model) : 'Record';
        return ucfirst($action) . ' ' . $modelName;
    }
}
