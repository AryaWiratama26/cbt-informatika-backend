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
    public function run(): void
    {
        $this->call(UsersTableSeeder::class);
        $this->call(AgamaSeeder::class);
        $this->call(PermissionTable::class);
        $this->call(JurusanSeeder::class);
    }
}
