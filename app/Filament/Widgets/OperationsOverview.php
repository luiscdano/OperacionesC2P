<?php

namespace App\Filament\Widgets;

use App\Models\Delivery;
use App\Models\PendingTask;
use App\Models\Project;
use App\Models\PurchaseOrder;
use App\Models\Request;
use App\Models\Supplier;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class OperationsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Proyectos activos', Project::where('status', 'active')->count())
                ->description('Proyectos en ejecución')
                ->icon(Heroicon::FolderOpen)
                ->color('success'),
            Stat::make('Solicitudes pendientes', Request::where('status', 'pending')->count())
                ->description('Esperando revisión')
                ->icon(Heroicon::DocumentText)
                ->color('warning'),
            Stat::make('Compras abiertas', PurchaseOrder::whereIn('status', ['quoted', 'ordered', 'partial'])->count())
                ->description('Cotizadas, ordenadas o parciales')
                ->icon(Heroicon::DocumentCurrencyDollar)
                ->color('info'),
            Stat::make('Entregas pendientes', Delivery::whereIn('status', ['pending', 'partial'])->count())
                ->description('Pendientes o parciales')
                ->icon(Heroicon::ClipboardDocumentCheck)
                ->color('warning'),
            Stat::make('Pendientes críticos', PendingTask::whereIn('priority', ['high', 'urgent'])
                ->whereIn('status', ['pending', 'in_progress'])
                ->count())
                ->description('Alta prioridad sin cerrar')
                ->icon(Heroicon::ExclamationTriangle)
                ->color('danger'),
            Stat::make('Suplidores activos', Supplier::where('status', 'active')->count())
                ->description('Disponibles para consulta')
                ->icon(Heroicon::BuildingStorefront)
                ->color('success'),
        ];
    }
}
