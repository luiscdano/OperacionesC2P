<?php

namespace Database\Seeders;

use App\Models\AcademicResult;
use App\Models\AcademicSubject;
use App\Models\Delivery;
use App\Models\Discipline;
use App\Models\Material;
use App\Models\MaterialRequirement;
use App\Models\PendingTask;
use App\Models\Project;
use App\Models\PurchaseOrder;
use App\Models\Request as MaterialRequest;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@operacionesc2p.test'],
            [
                'name' => 'Administrador Demo',
                'password' => Hash::make('OperacionesC2P2026!'),
            ],
        );

        $project = Project::updateOrCreate(
            ['name' => 'Los Lagos - Villa Salobre 18'],
            [
                'location' => 'Los Lagos, Bávaro',
                'client_name' => 'Cliente Demo',
                'responsible' => 'Coordinación C2P',
                'status' => 'active',
                'start_date' => now()->subDays(18)->toDateString(),
                'notes' => 'Proyecto demo para validar control de materiales, compras y entregas.',
            ],
        );

        $supportProject = Project::updateOrCreate(
            ['name' => 'Oficinas C2P - Adecuación Interna'],
            [
                'location' => 'Santo Domingo',
                'client_name' => 'Corporación 2 Puntas',
                'responsible' => 'Equipo Operativo',
                'status' => 'paused',
                'start_date' => now()->subDays(45)->toDateString(),
                'notes' => 'Proyecto secundario para mostrar filtros por estado.',
            ],
        );

        $disciplines = collect([
            ['name' => 'HVAC', 'description' => 'Climatización y equipos de aire acondicionado.'],
            ['name' => 'Instalación Eléctrica', 'description' => 'Canalizaciones, cableado, breakers y tableros.'],
            ['name' => 'Sanitaria', 'description' => 'Tuberías, accesorios y puntos sanitarios.'],
            ['name' => 'Telecomunicaciones', 'description' => 'Cableado y puntos de datos.'],
        ])->mapWithKeys(fn (array $data): array => [
            $data['name'] => Discipline::updateOrCreate(
                ['name' => $data['name']],
                ['description' => $data['description'], 'status' => 'active'],
            ),
        ]);

        $materials = collect([
            ['name' => 'Aire acondicionado 12,000 BTU', 'category' => 'HVAC', 'unit' => 'unidad'],
            ['name' => 'Tornillos', 'category' => 'Ferretería', 'unit' => 'caja'],
            ['name' => 'Cable THHN #12', 'category' => 'Eléctrico', 'unit' => 'metro'],
            ['name' => 'Breaker 20A', 'category' => 'Eléctrico', 'unit' => 'unidad'],
            ['name' => 'Tubería PVC', 'category' => 'Sanitaria', 'unit' => 'tramo'],
            ['name' => 'Tubería cobre', 'category' => 'HVAC', 'unit' => 'pie'],
        ])->mapWithKeys(fn (array $data): array => [
            $data['name'] => Material::updateOrCreate(
                ['name' => $data['name']],
                [
                    'category' => $data['category'],
                    'unit' => $data['unit'],
                    'description' => 'Material demo de uso recurrente.',
                    'status' => 'active',
                ],
            ),
        ]);

        $suppliers = collect([
            ['name' => 'Clima Caribe Demo', 'category' => 'HVAC', 'contact_name' => 'María Santos', 'phone' => '809-555-0101', 'email' => 'ventas@climacaribe.test', 'rnc' => '000-0000000-1'],
            ['name' => 'Eléctricos del Norte Demo', 'category' => 'Eléctrico', 'contact_name' => 'Carlos Mejía', 'phone' => '809-555-0102', 'email' => 'cotizaciones@electricosnorte.test', 'rnc' => '000-0000000-2'],
            ['name' => 'Ferretería Central Demo', 'category' => 'Ferretería', 'contact_name' => 'Ana Ruiz', 'phone' => '809-555-0103', 'email' => 'servicio@ferreteriacentral.test', 'rnc' => '000-0000000-3'],
            ['name' => 'Suplidora PVC Demo', 'category' => 'Sanitaria', 'contact_name' => 'Pedro Gil', 'phone' => '809-555-0104', 'email' => 'ordenes@suplidorapvc.test', 'rnc' => '000-0000000-4'],
        ])->mapWithKeys(fn (array $data): array => [
            $data['name'] => Supplier::updateOrCreate(
                ['name' => $data['name']],
                [...$data, 'notes' => 'Suplidor demo para validación interna.', 'status' => 'active'],
            ),
        ]);

        MaterialRequirement::updateOrCreate(
            [
                'project_id' => $project->id,
                'discipline_id' => $disciplines['HVAC']->id,
                'material_id' => $materials['Aire acondicionado 12,000 BTU']->id,
            ],
            [
                'required_quantity' => 4,
                'ordered_quantity' => 2,
                'received_quantity' => 1,
                'used_quantity' => 0,
                'unit_cost' => 28500,
                'status' => 'partial',
                'notes' => 'Pendiente confirmar fecha de llegada de los equipos restantes.',
            ],
        );

        MaterialRequirement::updateOrCreate(
            [
                'project_id' => $project->id,
                'discipline_id' => $disciplines['Instalación Eléctrica']->id,
                'material_id' => $materials['Cable THHN #12']->id,
            ],
            [
                'required_quantity' => 500,
                'ordered_quantity' => 500,
                'received_quantity' => 500,
                'used_quantity' => 320,
                'unit_cost' => 42,
                'status' => 'received',
                'notes' => 'Material disponible en obra.',
            ],
        );

        MaterialRequirement::updateOrCreate(
            [
                'project_id' => $project->id,
                'discipline_id' => $disciplines['Sanitaria']->id,
                'material_id' => $materials['Tubería PVC']->id,
            ],
            [
                'required_quantity' => 60,
                'ordered_quantity' => 30,
                'received_quantity' => 20,
                'used_quantity' => 12,
                'unit_cost' => 310,
                'status' => 'partial',
                'notes' => 'Revisar disponibilidad para completar requerimiento.',
            ],
        );

        MaterialRequirement::updateOrCreate(
            [
                'project_id' => $supportProject->id,
                'discipline_id' => $disciplines['Instalación Eléctrica']->id,
                'material_id' => $materials['Breaker 20A']->id,
            ],
            [
                'required_quantity' => 8,
                'ordered_quantity' => 0,
                'received_quantity' => 0,
                'used_quantity' => 0,
                'unit_cost' => 650,
                'status' => 'pending',
                'notes' => 'Pendiente definir fecha de reactivación del proyecto.',
            ],
        );

        $request = MaterialRequest::updateOrCreate(
            [
                'project_id' => $project->id,
                'discipline_id' => $disciplines['HVAC']->id,
                'requested_by' => 'Encargado HVAC Demo',
            ],
            [
                'priority' => 'high',
                'required_date' => now()->addDays(5)->toDateString(),
                'status' => 'approved',
                'notes' => 'Solicitud demo para completar equipos de climatización.',
            ],
        );
        $request->items()->delete();
        $request->items()->createMany([
            ['material_id' => $materials['Aire acondicionado 12,000 BTU']->id, 'quantity' => 2, 'notes' => 'Equipos pendientes de completar.'],
            ['material_id' => $materials['Tubería cobre']->id, 'quantity' => 120, 'notes' => 'Material de instalación asociado.'],
        ]);

        $electricRequest = MaterialRequest::updateOrCreate(
            [
                'project_id' => $project->id,
                'discipline_id' => $disciplines['Instalación Eléctrica']->id,
                'requested_by' => 'Supervisor Eléctrico Demo',
            ],
            [
                'priority' => 'medium',
                'required_date' => now()->addDays(9)->toDateString(),
                'status' => 'pending',
                'notes' => 'Solicitud pendiente de revisión.',
            ],
        );
        $electricRequest->items()->delete();
        $electricRequest->items()->createMany([
            ['material_id' => $materials['Breaker 20A']->id, 'quantity' => 6, 'notes' => 'Para tablero secundario.'],
            ['material_id' => $materials['Tornillos']->id, 'quantity' => 3, 'notes' => 'Consumo de instalación.'],
        ]);

        $purchaseOrder = PurchaseOrder::updateOrCreate(
            ['order_number' => 'OC-DEMO-0001'],
            [
                'project_id' => $project->id,
                'supplier_id' => $suppliers['Clima Caribe Demo']->id,
                'order_date' => now()->subDays(4)->toDateString(),
                'expected_delivery_date' => now()->addDays(6)->toDateString(),
                'status' => 'partial',
                'subtotal' => 57000,
                'tax' => 10260,
                'total' => 67260,
                'notes' => 'Compra demo con entrega parcial.',
            ],
        );
        $purchaseOrder->items()->delete();
        $purchaseOrder->items()->createMany([
            ['material_id' => $materials['Aire acondicionado 12,000 BTU']->id, 'quantity' => 2, 'unit_price' => 28500, 'total' => 57000],
        ]);

        $sanitaryOrder = PurchaseOrder::updateOrCreate(
            ['order_number' => 'OC-DEMO-0002'],
            [
                'project_id' => $project->id,
                'supplier_id' => $suppliers['Suplidora PVC Demo']->id,
                'order_date' => now()->subDays(1)->toDateString(),
                'expected_delivery_date' => now()->addDays(3)->toDateString(),
                'status' => 'ordered',
                'subtotal' => 9300,
                'tax' => 1674,
                'total' => 10974,
                'notes' => 'Orden demo pendiente de entrega.',
            ],
        );
        $sanitaryOrder->items()->delete();
        $sanitaryOrder->items()->createMany([
            ['material_id' => $materials['Tubería PVC']->id, 'quantity' => 30, 'unit_price' => 310, 'total' => 9300],
        ]);

        Delivery::updateOrCreate(
            ['project_id' => $project->id, 'purchase_order_id' => $purchaseOrder->id],
            [
                'received_by' => 'Almacén Demo',
                'delivery_date' => now()->subDay()->toDateString(),
                'status' => 'partial',
                'notes' => 'Recibido 1 equipo de 2 ordenados.',
            ],
        );

        PendingTask::updateOrCreate(
            ['project_id' => $project->id, 'title' => 'Confirmar fecha de entrega HVAC'],
            [
                'type' => 'delivery',
                'responsible' => 'Compras',
                'due_date' => now()->addDays(2)->toDateString(),
                'priority' => 'urgent',
                'status' => 'pending',
                'notes' => 'Validar con suplidor disponibilidad de equipos restantes.',
            ],
        );

        PendingTask::updateOrCreate(
            ['project_id' => $project->id, 'title' => 'Revisar aprobación de solicitud eléctrica'],
            [
                'type' => 'approval',
                'responsible' => 'Coordinación',
                'due_date' => now()->addDays(4)->toDateString(),
                'priority' => 'high',
                'status' => 'in_progress',
                'notes' => 'Solicitud pendiente de confirmación interna.',
            ],
        );

        PendingTask::updateOrCreate(
            ['project_id' => $supportProject->id, 'title' => 'Actualizar cantidades antes de reactivar proyecto'],
            [
                'type' => 'material',
                'responsible' => 'Operaciones',
                'due_date' => now()->addDays(12)->toDateString(),
                'priority' => 'medium',
                'status' => 'pending',
                'notes' => 'Validar requerimientos antes de continuar compras.',
            ],
        );

        $academicSubjects = collect([
            [
                'code' => 'MAT-101',
                'name' => 'Matemática Aplicada',
                'area' => 'Ciencias',
                'level' => 'Básico',
                'teacher_name' => 'Laura Peña',
                'credits' => 4,
            ],
            [
                'code' => 'LOG-201',
                'name' => 'Lógica de Programación',
                'area' => 'Tecnología',
                'level' => 'Intermedio',
                'teacher_name' => 'Carlos Mejía',
                'credits' => 3,
            ],
            [
                'code' => 'COM-110',
                'name' => 'Comunicación Profesional',
                'area' => 'Humanidades',
                'level' => 'Básico',
                'teacher_name' => 'Ana Ruiz',
                'credits' => 2,
            ],
        ])->mapWithKeys(fn (array $data): array => [
            $data['code'] => AcademicSubject::updateOrCreate(
                ['code' => $data['code']],
                [
                    ...$data,
                    'status' => 'active',
                    'description' => 'Materia demo para validar la gestión académica.',
                ],
            ),
        ]);

        collect([
            ['subject' => 'MAT-101', 'student_name' => 'Estudiante Demo 01', 'evaluation_name' => 'Parcial 1', 'score' => 86, 'status' => 'passed', 'days_ago' => 5],
            ['subject' => 'MAT-101', 'student_name' => 'Estudiante Demo 02', 'evaluation_name' => 'Parcial 1', 'score' => 61, 'status' => 'review', 'days_ago' => 4],
            ['subject' => 'LOG-201', 'student_name' => 'Estudiante Demo 03', 'evaluation_name' => 'Proyecto práctico', 'score' => 94, 'status' => 'passed', 'days_ago' => 2],
            ['subject' => 'COM-110', 'student_name' => 'Estudiante Demo 04', 'evaluation_name' => 'Ensayo final', 'score' => 58, 'status' => 'failed', 'days_ago' => 1],
        ])->each(fn (array $data): AcademicResult => AcademicResult::updateOrCreate(
            [
                'academic_subject_id' => $academicSubjects[$data['subject']]->id,
                'student_name' => $data['student_name'],
                'evaluation_name' => $data['evaluation_name'],
            ],
            [
                'score' => $data['score'],
                'max_score' => 100,
                'status' => $data['status'],
                'evaluated_at' => now()->subDays($data['days_ago'])->toDateString(),
                'notes' => 'Resultado demo para validar filtros y estados académicos.',
            ],
        ));
    }
}
