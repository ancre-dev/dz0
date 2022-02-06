<?php


namespace App\Http\Controllers;
use App\User;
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
        $users = User::all();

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

        //$ab = $user->getRoles();

        //Bouncer::retract($ab)->from($user);
       return Bouncer::sync($user)->roles($request->roles);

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
