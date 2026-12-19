<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;

trait Audited
{
    public static function bootAudited(): void
    {
        static::created(fn ($m) => $m->recordAudit('création'));
        static::updated(function ($m) {
            if (array_diff(array_keys($m->getChanges()), ['updated_at'])) {
                $m->recordAudit('modification');
            }
        });
        static::deleted(fn ($m) => $m->recordAudit('suppression'));
    }

    public function recordAudit(string $action): void
    {
        // Les actions en console (seeders, migrations) ne sont pas des actions utilisateur.
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return;
        }
        try {
            AuditLog::create([
                'user_id' => auth()->id(),
                'action' => $action,
                'model' => class_basename($this),
                'model_id' => $this->getKey(),
                'label' => mb_substr($this->auditLabel(), 0, 250),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function auditLabel(): string
    {
        $a = $this->attributes;

        return (string) ($a['name'] ?? $a['title'] ?? $a['code'] ?? $a['matricule'] ?? '#'.$this->getKey());
    }
}
