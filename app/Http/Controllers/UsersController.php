<?php
namespace App\Http\Controllers;
use App\User;
use App\Pilot;
use App\Packer;
use App\Instructor;
use Bouncer;

use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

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

        if($user->isNotAn('admin')) {

            $users = User::with(['instructor','pilot','packer','tasks'])
            ->where('id','=',$user->id)
            ->get();

        } else {

            $users = User::with(['instructor','pilot','packer','tasks'])->get();
        }


        $users->map(function ($u) {
               
                $u["roles"] = $u->getRoles();

            });

        return $users;
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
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


        $tasks = [];
        foreach ($request->tasks as $t) {
            $tasks[$t['id']] = ['price' => $t['price']];
        }

        $user->tasks()->attach($tasks);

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
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
         
        $user = User::find($id);
        $user->update($request->all());


        $tasks = [];
        
        foreach ($request->tasks as $t) {
            $tasks[$t['id']] = ['price' => $t['price']];
        }

        $user->tasks()->sync($tasks);

      $this->addMainRoles($request->instructor, $request->pilot, $request->packer, $user);
       return Bouncer::sync($user)->roles($request->roles);

    
    }


    public function updateStatus(Request $request, $id)
    {
        $user = User::find($id);
         $user->update(['status' => $request->status]);

         
         return $user;
    }

    private function addMainRoles($instructor_id, $pilot_id, $packer_id, $user) {


        if($instructor_id) {

            $instructor = Instructor::find($instructor_id)->first();
             $user->instructor()->save($instructor);

        }

        if( $pilot_id ) {

            $pilot = Pilot::find($pilot_id)->first();
             $user->pilot()->save($pilot);
            
        }

        if( $packer_id ) {

            $packer = Packer::find($packer_id)->first();


             $user->packer()->save($packer);
            
        }


    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        
    }
}
