<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EncounterLabSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void){
            $now = now();

            $tenantId = DB::table('tenants')->insertGetId([
                'uuid' => Str::uuid()->toString(),
                'name' => 'Clinic Lab',
                'slug' => 'clinic-lab-' . Str::random(4), ,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
