<?php

namespace App\Support;

class C2pOptions
{
    public static function activeStatus(): array
    {
        return [
            'active' => 'Activo',
            'inactive' => 'Inactivo',
        ];
    }

    public static function projectStatus(): array
    {
        return [
            'active' => 'Activo',
            'paused' => 'Pausado',
            'closed' => 'Cerrado',
        ];
    }

    public static function requirementStatus(): array
    {
        return [
            'pending' => 'Pendiente',
            'ordered' => 'Ordenado',
            'partial' => 'Parcial',
            'received' => 'Recibido',
            'completed' => 'Completado',
            'cancelled' => 'Cancelado',
        ];
    }

    public static function requestStatus(): array
    {
        return [
            'pending' => 'Pendiente',
            'approved' => 'Aprobada',
            'in_purchase' => 'En compra',
            'received' => 'Recibida',
            'cancelled' => 'Cancelada',
        ];
    }

    public static function purchaseStatus(): array
    {
        return [
            'quoted' => 'Cotizada',
            'ordered' => 'Ordenada',
            'partial' => 'Parcial',
            'received' => 'Recibida',
            'cancelled' => 'Cancelada',
        ];
    }

    public static function deliveryStatus(): array
    {
        return [
            'pending' => 'Pendiente',
            'partial' => 'Parcial',
            'complete' => 'Completa',
        ];
    }

    public static function taskStatus(): array
    {
        return [
            'pending' => 'Pendiente',
            'in_progress' => 'En proceso',
            'completed' => 'Completado',
            'cancelled' => 'Cancelado',
        ];
    }

    public static function priority(): array
    {
        return [
            'low' => 'Baja',
            'medium' => 'Media',
            'high' => 'Alta',
            'urgent' => 'Urgente',
        ];
    }

    public static function taskType(): array
    {
        return [
            'payment' => 'Pago',
            'delivery' => 'Entrega',
            'quotation' => 'Cotización',
            'approval' => 'Aprobación',
            'material' => 'Material',
            'other' => 'Otro',
        ];
    }

    public static function auditArea(): array
    {
        return [
            'access' => 'Accesos',
            'data' => 'Datos',
            'operations' => 'Operaciones',
            'configuration' => 'Configuración',
            'security' => 'Seguridad',
        ];
    }

    public static function auditSeverity(): array
    {
        return [
            'low' => 'Baja',
            'medium' => 'Media',
            'high' => 'Alta',
            'critical' => 'Crítica',
        ];
    }

    public static function auditStatus(): array
    {
        return [
            'open' => 'Abierta',
            'in_progress' => 'En proceso',
            'resolved' => 'Resuelta',
            'closed' => 'Cerrada',
        ];
    }

    public static function auditResult(): array
    {
        return [
            'ok' => 'Correcto',
            'observation' => 'Observación',
            'finding' => 'Hallazgo',
            'critical' => 'Crítico',
        ];
    }

    public static function label(array $options, ?string $state): string
    {
        return $options[$state] ?? $state ?? '-';
    }

    public static function statusColor(?string $state): string
    {
        return match ($state) {
            'active', 'received', 'complete', 'completed', 'ok', 'resolved', 'closed' => 'success',
            'pending', 'quoted', 'partial', 'paused', 'observation', 'open' => 'warning',
            'ordered', 'in_purchase', 'in_progress', 'approved' => 'info',
            'urgent', 'cancelled', 'critical', 'finding' => 'danger',
            default => 'gray',
        };
    }

    public static function priorityColor(?string $state): string
    {
        return match ($state) {
            'urgent', 'critical' => 'danger',
            'high' => 'warning',
            'medium' => 'info',
            default => 'gray',
        };
    }
}
