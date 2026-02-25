<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use App\Models\WorkingHour;
use App\Models\Attendance;
use App\Models\JustificationSession;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // Créer les heures de travail (8h00 - 17h00)
        WorkingHour::create([
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
            'effective_date' => Carbon::now()->subDays(30)->format('Y-m-d'),
        ]);

        // Récupérer l'employé
        $employeeUser = User::where('email', 'employee@attendance.com')->first();
        $employee = Employee::where('user_id', $employeeUser->id)->first();

        // Créer des présences avec retards pour les 7 derniers jours
        $dates = [
            ['date' => Carbon::now()->subDays(6)->format('Y-m-d'), 'check_in' => '08:00:00', 'delay' => 0],
            ['date' => Carbon::now()->subDays(5)->format('Y-m-d'), 'check_in' => '08:15:00', 'delay' => 15],
            ['date' => Carbon::now()->subDays(4)->format('Y-m-d'), 'check_in' => '08:30:00', 'delay' => 30],
            ['date' => Carbon::now()->subDays(3)->format('Y-m-d'), 'check_in' => '08:00:00', 'delay' => 0],
            ['date' => Carbon::now()->subDays(2)->format('Y-m-d'), 'check_in' => '08:45:00', 'delay' => 45],
            ['date' => Carbon::now()->subDays(1)->format('Y-m-d'), 'check_in' => '08:20:00', 'delay' => 20],
            ['date' => Carbon::now()->format('Y-m-d'), 'check_in' => '08:10:00', 'delay' => 10],
        ];

        foreach ($dates as $data) {
            Attendance::create([
                'employee_id' => $employee->id,
                'date' => $data['date'],
                'check_in_time' => $data['check_in'],
                'check_out_time' => '17:00:00',
                'delay_minutes' => $data['delay'],
                'attendance_source' => 'manual',
            ]);
        }

        // Créer une session de justification ouverte
        JustificationSession::create([
            'start_date' => Carbon::now()->subDays(7)->format('Y-m-d'),
            'end_date' => Carbon::now()->addDays(7)->format('Y-m-d'),
            'status' => 'open',
        ]);

        echo "✅ Données de test créées avec succès!\n";
        echo "- Heures de travail: 08:00 - 17:00\n";
        echo "- 7 présences créées (dont 5 avec retards)\n";
        echo "- Session de justification ouverte\n";
    }
}
