<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $user = User::firstOrCreate(
                ['email' => 'demo@casacuenta.test'],
                ['name' => 'Alex Demo', 'password' => 'demo-casacuenta']
            );
            $home = $user->ownedHouseholds()->firstOrCreate(['name' => 'Hogar de ejemplo']);
            $home->members()->syncWithoutDetaching([$user->id]);
            if ($home->movements()->exists()) {
                return;
            }
            $entries = [
                ['income', 'Trabajo', 'Ingreso mensual', 145000, 1],
                ['expense', 'Vivienda', 'Arriendo', 45000, 2],
                ['expense', 'Alimentación', 'Compra del mercado', 12850, 5],
                ['expense', 'Transporte', 'Transporte semanal', 2400, 8],
                ['expense', 'Servicios', 'Internet del hogar', 2800, 12],
                ['expense', 'Salud', 'Farmacia', 1850, 16],
            ];
            foreach ($entries as [$type, $category, $description, $amount, $day]) {
                $home->movements()->create([
                    'user_id' => $user->id, 'type' => $type, 'category' => $category,
                    'description' => $description, 'amount_cents' => $amount,
                    'occurred_on' => now()->startOfMonth()->addDays($day - 1)->toDateString(),
                ]);
            }
            $home->budgets()->firstOrCreate(['month' => now()->format('Y-m')], ['amount_cents' => 90000]);
        });
    }
}
