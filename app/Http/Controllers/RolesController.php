<?php
namespace App\Http\Controllers;
use Silber\Bouncer\Database\Ability;
use Silber\Bouncer\Database\Role;

use App\Http\Controllers\Controller;

use Bouncer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        
        $roles = Role::with('abilities')->get();

        $roles->map(function($r){

            $r['rules'] = collect($r->abilities)->pluck('name')->all();
        });

        return $roles;


        
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $name = str_replace(' ', '-',$request->title);



        if($request->rules)

        {
            return Bouncer::allow($name)->to($request->rules);

        } else {

            Bouncer::role()->firstOrCreate([
                'name' => $name,
                'title' => $request->title,
            ]);

        }



    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //return Role::with('abilities')->get();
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

        $role = Role::find($id);
        $role->update($request->all());

        $rules = $role->getAbilities()->pluck('name');

        Bouncer::disallow($role->name)->to($rules);
        Bouncer::allow($role->name)->to($request->rules);

        return $rules;

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
