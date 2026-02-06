<?php

namespace App\Models\Traits;

use App\Models\AuditLog;
use Illuminate\Support\Arr;

trait Auditable
{
    public static function bootAuditable()
    {
        static::created(function ($model) {
            $model->writeAudit('created');
        });

        static::updated(function ($model) {
            if ($model->wasChanged()) {
                $model->writeAudit('updated');
            }
        });

        static::deleted(function ($model) {
            $model->writeAudit('deleted');
        });
    }

    protected function writeAudit(string $action): void
    {
        $userId = auth()->id();
        $officeId = auth()->check() ? auth()->user()->office_id : $this->resolveOfficeId();
        $request = app()->runningInConsole() ? null : request();

        AuditLog::create([
            'user_id' => $userId,
            'office_id' => $officeId,
            'auditable_type' => get_class($this),
            'auditable_id' => $this->getKey(),
            'action' => $action,
            'changes' => $this->formatChanges($action),
            'description' => $this->auditDescription($action),
            'ip_address' => $request ? $request->ip() : null,
            'user_agent' => $request ? $request->userAgent() : null,
        ]);
    }

    protected function formatChanges(string $action): array
    {
        $hidden = array_merge($this->getHidden(), ['password', 'remember_token']);

        if ($action === 'updated') {
            $changes = $this->getChanges();
            $old = Arr::only($this->getOriginal(), array_keys($changes));

            return [
                'old' => Arr::except($old, $hidden),
                'new' => Arr::except($changes, $hidden),
            ];
        }

        $attributes = Arr::except($this->getAttributes(), $hidden);

        return [
            $action === 'deleted' ? 'old' : 'new' => $attributes,
        ];
    }

    protected function auditDescription(string $action): string
    {
        $modelName = class_basename($this);

        return sprintf('%s %s', $modelName, $action);
    }

    protected function resolveOfficeId(): ?int
    {
        if (isset($this->office_id)) {
            return $this->office_id;
        }

        if (method_exists($this, 'office')) {
            return optional($this->office)->id;
        }

        if (method_exists($this, 'client')) {
            return optional($this->client)->office_id;
        }

        return null;
    }
}
