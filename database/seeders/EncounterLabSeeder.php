<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EncounterLabSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::transaction(function (): void{
            $now = now();
            
            for($t=1;$t<=3;$t++){
            $tenantIds[] = DB::table('tenants')->insertGetId([
                'uuid' => Str::uuid()->toString(),
                'name' => 'Clinic Lab',
                'slug' => 'clinic-lab-' . Str::random(4),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
            }
            
            for($m=1;$m<=9;$m++){
            $memberIds[] = DB::table('members')->insertGetId([
                'uuid' => Str::uuid()->toString(),
                'name' => 'test member',
                'email' => 'member_' . Str::random(10) . '@example.com',
                'age' => 45,
                'dob' => '1978-01-01',
                'status' => 'active',
                'tenant_id' => $tenantIds[array_rand($tenantIds)],
                'meta' => json_encode(['risk_tier' => 'medium']),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

            $providerId = DB::table('providers')->insertGetId([
                'name' => 'test provider',
                'tenant_id' => $tenantIds[array_rand($tenantIds)],
                'npi' => (string) rand(1000000000, 9999999999),
                'created_at' => $now,
                'updated_at' => $now,
            ]);

        $statuses = ['scheduled', 'completed', 'cancelled'];
        $rows = [];

        for($i=0; $i<10000; $i++){
            $rows[] = [
                'tenant_id' => $tenantIds[array_rand($tenantIds)],
                'member_id' => $memberIds[array_rand($memberIds)],
                'provider_id' => $providerId,
                'service_date' => now()->subDays(rand(0, 365))->toDateString(),
                'status' => $statuses[array_rand($statuses)],
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        foreach(array_chunk($rows, 1000) as $chunk){
            DB::table('encounters')->insert($chunk);
        }//array_chunk() splits a single array into smaller arrays (chunks) of a specified size
                
    });
        }
}
