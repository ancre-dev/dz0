<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;

use Bouncer;
class ViewReportsAbilitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $ability = Bouncer::ability()->firstOrCreate([
            'name' => 'view-reports',
            'title' => 'View Reports',
        ]);
        
        Bouncer::allow('instructor')->to($ability);
        Bouncer::allow('manager')->to($ability);
        Bouncer::allow('packer')->to($ability);
        Bouncer::allow('pilot')->to($ability);
        Bouncer::allow('floor-staff')->to($ability);
        
        Bouncer::assign('packer')->to([21]);
    }
}
