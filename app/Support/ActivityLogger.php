<?php

namespace App\Support;

use App\Models\ActivityLog;
use App\Models\Delivery;
use App\Models\Discipline;
use App\Models\Material;
use App\Models\MaterialRequirement;
use App\Models\PendingTask;
use App\Models\Project;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Request;
use App\Models\RequestItem;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class ActivityLogger
{
    public static function record(string $event, ?Model $subject = null, ?string $description = null, array $properties = []): void
    {
        if (! Schema::hasTable('activity_logs')) {
            return;
        }

        if ($subject instanceof ActivityLog) {
            return;
        }

        $request = app()->bound('request') ? request() : null;

        ActivityLog::create([
            'user_id' => Auth::id(),
            'event' => $event,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'subject_label' => $subject ? self::subjectLabel($subject) : null,
            'description' => $description ?? self::description($event, $subject),
            'url' => app()->runningInConsole() ? null : $request?->fullUrl(),
            'ip_address' => app()->runningInConsole() ? null : $request?->ip(),
            'user_agent' => app()->runningInConsole() ? null : $request?->userAgent(),
            'properties' => $properties ?: null,
        ]);
    }

    public static function modelChanged(string $event, Model $model): void
    {
        $properties = [];

        if ($event === 'updated') {
            $changes = collect($model->getChanges())
                ->except(['updated_at'])
                ->map(fn (mixed $value, string $key): array => [
                    'old' => $model->getOriginal($key),
                    'new' => $value,
                ])
                ->all();

            $properties = ['changes' => $changes];
        }

        self::record($event, $model, properties: $properties);
    }

    private static function description(string $event, ?Model $subject): string
    {
        $action = match ($event) {
            'created' => 'creó',
            'updated' => 'actualizó',
            'deleted' => 'eliminó',
            default => 'registró actividad en',
        };

        if (! $subject) {
            return 'Se registró actividad en el sistema.';
        }

        return sprintf('Se %s %s: %s.', $action, self::subjectName($subject), self::subjectLabel($subject));
    }

    private static function subjectLabel(Model $model): string
    {
        foreach (['name', 'title', 'order_number', 'requested_by', 'received_by', 'email'] as $attribute) {
            if (filled($model->getAttribute($attribute))) {
                return (string) $model->getAttribute($attribute);
            }
        }

        return class_basename($model).' #'.$model->getKey();
    }

    private static function subjectName(Model $model): string
    {
        return match ($model::class) {
            Project::class => 'proyecto',
            Discipline::class => 'disciplina',
            Material::class => 'material',
            Supplier::class => 'suplidor',
            MaterialRequirement::class => 'requerimiento',
            Request::class => 'solicitud',
            RequestItem::class => 'material solicitado',
            PurchaseOrder::class => 'orden de compra',
            PurchaseOrderItem::class => 'línea de compra',
            Delivery::class => 'entrega',
            PendingTask::class => 'pendiente',
            default => strtolower(class_basename($model)),
        };
    }
}
