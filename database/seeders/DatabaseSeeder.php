<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // Esta es la línea que llama a tu seeder
        $this->call(RaffleNumberSeeder::class); 
    }
}


