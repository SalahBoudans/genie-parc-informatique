<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if($request->search)
            $users = DB::table('users')->where('name','like',"%$request->search%")->get();
        else
            $users = DB::table('users')->get();
            
            foreach ($users as $user) {
                $user->created_at = Carbon::parse($user->created_at)->format('Y/m/d');
            }
        return view('admin.users',[
            'title'=> 'Laravel-Users',
            'users'=> $users
        ]);
    }
    /**
     * Create the specified resource in storage.
     */
    public function create(){
        dd("hello world");
    }
    /**
     * Update the specified resource in storage.
     */
    
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'role' => 'required',
            'email' => 'required',
        ]);
        $user = User::findorFail($request->id);
        $user->name = $request->name;
        $user->role = $request->role;
        $user->email = $request->email;
        $user->save();
        return back()->with('success', "L'utilisateur a été mis à jour");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request)
    {
        User::findorFail($request->id)->delete();
        return back()->with('success', "L'utilisateur a été supprimée");
    }
}
