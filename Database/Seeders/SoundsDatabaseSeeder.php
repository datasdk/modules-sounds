<?php

namespace Modules\Sounds\Database\Seeders;

use Illuminate\Database\Seeder;
use Model;

class SoundsDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Model::unguard();

        // $this->call("OthersTableSeeder");
    }
}
