<?php

namespace Database\Seeders;

use App\Models\RaffleNumber;
use Illuminate\Database\Seeder;

class RaffleNumberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for ($i = 1; $i <= 10000; $i++) {
            RaffleNumber::create([
                'number' => str_pad($i, 5, '0', STR_PAD_LEFT),
                'status' => 'available',
            ]);
        }
    }
}
