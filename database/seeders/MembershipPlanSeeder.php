<?php

namespace Database\Seeders;

use App\Models\MembershipPlan;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MembershipPlanSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        MembershipPlan::create([
            'name' => 'INS IndoNewsSpecial Premium',
            'slug' => 'ins-indonewspecial-premium',
            'description' => 'Akses ke seluruh artikel premium selama masa langganan aktif.',
            'price' => 29000,
            'currency' => 'IDR',
            'duration_days' => 30,
            'is_active' => true,
        ]);
    }
}