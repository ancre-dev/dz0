<?php

namespace App\Http\Controllers;

use Bouncer;
use Illuminate\Http\Request;
use Silber\Bouncer\Database\Role;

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

        $roles->map(function ($r): void {

            $r['rules'] = collect($r->abilities)->pluck('name')->all();
        });

        return $roles;

    }

    /**
     * Store a newly created resource in storage.
     *
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $name = str_replace(' ', '-', $request->title);

        if ($request->rules) {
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
        // return Role::with('abilities')->get();
    }

    /**
     * Update the specified resource in storage.
     *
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
