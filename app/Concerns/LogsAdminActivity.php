<?php

namespace App\Concerns;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

trait LogsAdminActivity
{
    public static function bootLogsAdminActivity(): void
    {
        static::created(function (Model $model): void {
            static::recordActivity('created', $model, 'Menambahkan data baru');
        });

        static::updated(function (Model $model): void {
            static::recordActivity('updated', $model, 'Memperbarui data');
        });

        static::deleted(function (Model $model): void {
            static::recordActivity('deleted', $model, 'Menghapus data');
        });
    }

    protected static function recordActivity(string $action, Model $model, string $verb): void
    {
        if (app()->runningInConsole() && ! app()->runningUnitTests()) {
            return;
        }

        $user = Auth::user();
        if (! $user) {
            return;
        }

        $label = $model->getAttribute('name')
            ?? $model->getAttribute('title')
            ?? $model->getAttribute('reference_code')
            ?? $model->getAttribute('key')
            ?? ('#'.$model->getKey());

        ActivityLog::query()->create([
            'user_id' => $user->getAuthIdentifier(),
            'action' => $action,
            'subject_type' => $model->getMorphClass(),
            'subject_id' => $model->getKey(),
            'subject_label' => (string) $label,
            'description' => sprintf('%s %s: %s', $verb, class_basename($model), (string) $label),
            'properties' => $action === 'updated' ? ['changed' => array_keys($model->getChanges())] : null,
            'ip_address' => request()->ip(),
        ]);
    }
}
