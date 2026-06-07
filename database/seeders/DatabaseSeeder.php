<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Hearing;
use App\Models\LegalCase;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create users
        $admin = User::create([
            'name' => 'Carlos Cartagena',
            'email' => 'admin@gestionlegal.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '+591 70000001',
            'specialization' => 'Administración General',
            'is_active' => true,
        ]);

        $lawyer = User::create([
            'name' => 'María García López',
            'email' => 'abogado@gestionlegal.com',
            'password' => Hash::make('password123'),
            'role' => 'lawyer',
            'phone' => '+591 70000002',
            'specialization' => 'Derecho Civil y Comercial',
            'is_active' => true,
        ]);

        $assistant = User::create([
            'name' => 'Juan Pérez Mamani',
            'email' => 'asistente@gestionlegal.com',
            'password' => Hash::make('password123'),
            'role' => 'assistant',
            'phone' => '+591 70000003',
            'specialization' => 'Asistente Legal',
            'is_active' => true,
        ]);

        // Create clients
        $client1 = Client::create([
            'first_name' => 'Roberto',
            'last_name' => 'Mendoza Quispe',
            'client_type' => 'natural',
            'document_type' => 'CI',
            'document_number' => '4523678-LP',
            'email' => 'roberto.mendoza@email.com',
            'phone' => '+591 71234567',
            'address' => 'Av. 6 de Agosto #2450, Zona Sopocachi',
            'city' => 'La Paz',
            'is_active' => true,
        ]);

        $client2 = Client::create([
            'first_name' => 'Ana',
            'last_name' => 'Fernández Vaca',
            'client_type' => 'natural',
            'document_type' => 'CI',
            'document_number' => '6789012-SC',
            'email' => 'ana.fernandez@email.com',
            'phone' => '+591 76543210',
            'address' => 'Calle Comercio #890',
            'city' => 'Santa Cruz',
            'is_active' => true,
        ]);

        $client3 = Client::create([
            'first_name' => 'Pedro',
            'last_name' => 'Vargas Tórrez',
            'client_type' => 'juridica',
            'document_type' => 'NIT',
            'document_number' => '1023456789',
            'email' => 'contacto@constructorasur.com',
            'phone' => '+591 22234567',
            'address' => 'Av. Arce #2130, Edificio Multicine',
            'city' => 'La Paz',
            'company_name' => 'Constructora del Sur S.R.L.',
            'company_nit' => '1023456789',
            'is_active' => true,
        ]);

        // Create legal cases
        $case1 = LegalCase::create([
            'case_number' => 'CASO-2024-0001',
            'title' => 'Demanda por incumplimiento de contrato',
            'description' => 'El cliente demanda a la empresa ABC por incumplimiento del contrato de servicios firmado en enero 2023.',
            'case_type' => 'civil',
            'status' => 'in_progress',
            'priority' => 'high',
            'client_id' => $client1->id,
            'lawyer_id' => $lawyer->id,
            'court' => 'Juzgado 3ro Civil de La Paz',
            'judge' => 'Dr. Fernando Rojas Medina',
            'filing_date' => '2024-01-15',
        ]);

        $case2 = LegalCase::create([
            'case_number' => 'CASO-2024-0002',
            'title' => 'Proceso de divorcio y división de bienes',
            'description' => 'Proceso de divorcio consensuado con acuerdo de división de bienes gananciales.',
            'case_type' => 'familiar',
            'status' => 'pending',
            'priority' => 'medium',
            'client_id' => $client2->id,
            'lawyer_id' => $lawyer->id,
            'court' => 'Juzgado 1ro de Familia de Santa Cruz',
            'judge' => 'Dra. Patricia Salazar',
            'filing_date' => '2024-02-20',
        ]);

        $case3 = LegalCase::create([
            'case_number' => 'CASO-2024-0003',
            'title' => 'Recurso administrativo contra resolución municipal',
            'description' => 'Impugnación de la resolución administrativa que deniega la licencia de construcción.',
            'case_type' => 'administrativo',
            'status' => 'open',
            'priority' => 'urgent',
            'client_id' => $client3->id,
            'lawyer_id' => $lawyer->id,
            'court' => 'Tribunal Administrativo de La Paz',
            'judge' => 'Dr. Miguel Ángel Ponce',
            'filing_date' => '2024-03-01',
        ]);

        $case4 = LegalCase::create([
            'case_number' => 'CASO-2024-0004',
            'title' => 'Demanda laboral por despido injustificado',
            'description' => 'Trabajador despedido sin causa justificada solicita reincorporación y pago de beneficios sociales.',
            'case_type' => 'laboral',
            'status' => 'in_progress',
            'priority' => 'high',
            'client_id' => $client1->id,
            'lawyer_id' => $lawyer->id,
            'court' => 'Juzgado del Trabajo de La Paz',
            'judge' => 'Dra. Carmen Gutiérrez',
            'filing_date' => '2024-02-10',
        ]);

        // Create hearings
        Hearing::create([
            'case_id' => $case1->id,
            'title' => 'Audiencia de conciliación',
            'description' => 'Primera audiencia para intentar conciliación entre las partes.',
            'hearing_date' => now()->addDays(3)->format('Y-m-d'),
            'hearing_time' => '09:30',
            'location' => 'Juzgado 3ro Civil de La Paz',
            'court_room' => 'Sala 2',
            'status' => 'scheduled',
        ]);

        Hearing::create([
            'case_id' => $case2->id,
            'title' => 'Audiencia de ratificación',
            'description' => 'Ratificación del acuerdo de divorcio por ambas partes.',
            'hearing_date' => now()->addDays(7)->format('Y-m-d'),
            'hearing_time' => '10:00',
            'location' => 'Juzgado 1ro de Familia de Santa Cruz',
            'court_room' => 'Sala 1',
            'status' => 'scheduled',
        ]);

        Hearing::create([
            'case_id' => $case3->id,
            'title' => 'Audiencia de prueba',
            'description' => 'Presentación de pruebas documentales del recurso administrativo.',
            'hearing_date' => now()->addDays(5)->format('Y-m-d'),
            'hearing_time' => '14:30',
            'location' => 'Tribunal Administrativo de La Paz',
            'court_room' => 'Sala Administrativa',
            'status' => 'scheduled',
        ]);

        Hearing::create([
            'case_id' => $case4->id,
            'title' => 'Audiencia de testigos',
            'description' => 'Declaración de testigos del demandante.',
            'hearing_date' => now()->subDays(2)->format('Y-m-d'),
            'hearing_time' => '11:00',
            'location' => 'Juzgado del Trabajo de La Paz',
            'court_room' => 'Sala 3',
            'status' => 'completed',
            'result' => 'Se recibieron las declaraciones de 3 testigos favorables al demandante.',
        ]);
    }
}
