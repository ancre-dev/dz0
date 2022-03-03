<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        DB::table('tasks')->insert([
            [
                'name' => 'wc',
                'type' => 'auto'
            ],
            [
                'name' => 'lb',
                'type' => 'auto'
            ]
        ]);
        
    }
}
