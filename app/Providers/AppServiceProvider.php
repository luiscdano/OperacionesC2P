<?php

namespace App\Providers;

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
use App\Support\ActivityLogger;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        foreach ($this->activityTrackedModels() as $model) {
            $model::created(fn ($record) => ActivityLogger::modelChanged('created', $record));
            $model::updated(fn ($record) => ActivityLogger::modelChanged('updated', $record));
            $model::deleted(fn ($record) => ActivityLogger::modelChanged('deleted', $record));
        }
    }

    /**
     * @return array<class-string<Model>>
     */
    private function activityTrackedModels(): array
    {
        return [
            Project::class,
            Discipline::class,
            Material::class,
            Supplier::class,
            MaterialRequirement::class,
            Request::class,
            RequestItem::class,
            PurchaseOrder::class,
            PurchaseOrderItem::class,
            Delivery::class,
            PendingTask::class,
        ];
    }
}
