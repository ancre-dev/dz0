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
        $users = User::with(['instructor','pilot','packer'])->get();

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


    // public function checkUniqueEmail($email) {

        
    //     // if () {

    //     //      return true;

    //     // } else {
    //     //     return false;
    //     // }

    //     return "error string";
    // }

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

     return $this->addMainRoles($request->instructor, $request->pilot, $request->packer, $user);

       return Bouncer::sync($user)->roles($request->roles);

    
    }

    private function addMainRoles($instructor_id, $pilot_id, $packer_id, $user) {

        return $user;

        if($instructor_id) {

            $instructor = Instructor::find($instructor_id);
             $user->instructor()->save($instructor);

        }

        if( $pilot_id ) {

            $pilot = Pilot::find($pilot_id);
             $user->pilot()->save($pilot);
            
        }

        if( $packer_id ) {

            $packer = Packer::find($packer_id);

            return $packer;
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
