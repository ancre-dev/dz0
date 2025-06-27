<?php

namespace App\Http\Controllers;

use App\Instructor;
use App\Packer;
use App\Pilot;
use App\Task;
use App\User;
use Bouncer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use function PHPUnit\Framework\returnArgument;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $user = Auth()->user();

        if (Bouncer::is($user)->a('manager', 'admin')) {

            $users = User::with(['instructor', 'pilot', 'packer', 'tasks'])
                ->orderBy('status', 'DESC')
                ->orderBy('created_at', 'DESC')
                ->get();
        } else {
            $users = User::with(['instructor', 'pilot', 'packer', 'tasks'])
                ->where('id', '=', $user->id)
                ->get();
        }


        $users->map(function ($u): void {

            $u['roles'] = $u->getRoles();

        });

        return $users;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'client_id' => $request->client_id,
            'password' => Hash::make($request->password),
        ]);

        $this->addMainRoles($request->instructor, $request->pilot, $request->packer, $user);

        return Bouncer::sync($user)->roles($request->roles);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {

        $user = User::find($id);
        $user->update($request->all());

        $this->addMainRoles($request->instructor, $request->pilot, $request->packer, $user);

        return Bouncer::sync($user)->roles($request->roles);

    }

    public function updateTasks(Request $request, $id)
    {

        $user = User::find($id);
        $user->update(['hourly_rate' => $request->hourly_rate]);

        $tasks = [];

        foreach ($request->tasks as $t) {
            if ($t['type'] == 'hr') {
                $tasks[$t['id']] = ['price' => 0];
            } else {
                $tasks[$t['id']] = ['price' => $t['price']];
            }
        }

        return $user->tasks()->sync($tasks);

    }

    public function updateStatus(Request $request, $id)
    {
        $user = User::find($id);
        $user->update(['status' => $request->status]);

        return $user;
    }

    private function addMainRoles($instructor_id, $pilot_id, $packer_id, $user)
    {

        if ($instructor_id && gettype($instructor_id) == 'integer') {

            $instructor = Instructor::find($instructor_id);
            $instructor->user()->associate($user)->save();

            $autoTasks = Task::where('name', 'jump')
                ->orWhere('name', 'wc')
                ->orWhere('name', 'lb')
                ->pluck('id');

            $user->tasks()->syncWithoutDetaching($autoTasks);

        }

        if ($pilot_id && gettype($pilot_id) == 'integer') {

            $pilot = Pilot::find($pilot_id);
            $pilot->user()->associate($user)->save();

            $autoTasks = Task::where('name', 'load')->pluck('id');
            $user->tasks()->syncWithoutDetaching($autoTasks);

        }

        if ($packer_id && gettype($packer_id) == 'integer') {

            $packer = Packer::find($packer_id);
            $packer->user()->associate($user)->save();

            $autoTasks = Task::where('name', 'pack')->pluck('id');

            $user->tasks()->syncWithoutDetaching($autoTasks);

        }
    }

    public function resetPassword(Request $request, $id)
    {

        $new = Hash::make($request->password);
        $user = User::find($id);
        $user->update(['password' => $new]);

        return $user;

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::find($id);
        $user->wages_reports()->delete();
        $user->wages()->delete();
        $user->tasks()->delete();

        return $user->delete(['cascade' => true]);
    }
}
