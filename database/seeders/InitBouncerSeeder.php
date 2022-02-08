<?php

 namespace Database\Seeders;
use Illuminate\Database\Seeder;

use App\User;
use App\AircraftLogs;
use App\PackingJob;
use Bouncer;

class InitBouncerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Bouncer::allow('admin')->everything();

        Bouncer::allow('admin')->to('users-mgmt');

        //---Bouncer::allow('manager')->everything();
        //---Bouncer::forbid('manager')->toManage(User::class);

        Bouncer::allow('manager')->to('settings-access');
        Bouncer::allow('manager')->to('sales-access');
        Bouncer::allow('manager')->to('void-transaction');
        Bouncer::allow('manager')->to('load-undo');

        Bouncer::allow('packer')->to('packing-jobs-mgmt');
        Bouncer::allow('pilot')->to('aircrafts-log-mgmt');

        Bouncer::allow('floor-staff')->to('manifest-access');
        Bouncer::allow('floor-staff')->to('checkin-access');
        Bouncer::allow('manager')->to('gear-tracking-access');

        Bouncer::assign('admin')->to([1, 10]);
        Bouncer::assign('manager')->to([11, 12]);

        // Bouncer::allow('editor')->to('create', Post::class);
        // Bouncer::allow('editor')->toOwn(Post::class);

    }
}
