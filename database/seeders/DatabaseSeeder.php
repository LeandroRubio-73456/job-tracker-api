<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::query()->firstOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Usuario Demo',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );

        $examples = [
            [
                'company' => 'Empresa Demo',
                'position' => 'Desarrollador Laravel',
                'status' => 'applied',
                'applied_at' => today()->subDays(4)->toDateString(),
                'deadline_at' => today()->addDays(10)->toDateString(),
                'interview_at' => null,
                'responded_at' => null,
                'notes' => 'Postulación de ejemplo para probar el seguimiento.',
            ],
            [
                'company' => 'Tech Solutions',
                'position' => 'Desarrollador Backend',
                'status' => 'interview',
                'applied_at' => today()->subDays(12)->toDateString(),
                'deadline_at' => null,
                'interview_at' => today()->addDays(3)->toDateString(),
                'responded_at' => today()->subDays(2)->toDateString(),
                'notes' => 'Revisar conceptos de API REST antes de la entrevista.',
            ],
            [
                'company' => 'Web Labs',
                'position' => 'Desarrollador Full Stack',
                'status' => 'rejected',
                'applied_at' => today()->subDays(30)->toDateString(),
                'deadline_at' => null,
                'interview_at' => today()->subDays(15)->toDateString(),
                'responded_at' => today()->subDays(10)->toDateString(),
                'notes' => 'Feedback: reforzar pruebas automáticas.',
            ],
        ];

        foreach ($examples as $example) {
            $user->jobApplications()->firstOrCreate(
                [
                    'company' => $example['company'],
                    'position' => $example['position'],
                ],
                $example,
            );
        }
    }
}
