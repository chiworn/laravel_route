<?php

namespace App\Http\Controllers;

use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\ViewServiceProvider;

class ValidateController extends Controller
{
    /** 
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = DB::table('tb_user')->get();
        return view('CrudValidate',compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $validate = $request->validate([
            'name'=>'required|string|max:10',
            'gender'=>'required|string',
         ]);
         DB::table('tb_user')->insert([
            "Name"=> $validate['name'],
            "gender"=> $validate['gender'],
            "creat_at"=> now(),
            "update_at"=> now(),
         ]);
         
         return redirect()->back()->with('success', 'User added successfully!');
    }
     public function finduser($id)
    {
          $user = DB::table('tb_user')->where('id', $id)->first();
          $users= DB::table('tb_user')->get();
         return view('Update',compact('user','users'));
    }
    
    public function update(Request $request, $id)
    {
        $validate = $request->validate([
            'name' => 'required|string|max:10',
            'gender' => 'required|string',
        ]);
        DB::table('tb_user')->where('id',$id)->update([
            "Name" => $validate['name'],
            "gender" => $validate['gender'],
            "update_at"=> now(),
        ]);
       $users = DB::table('tb_user')->get();
      return redirect()->route('index')->with('success', 'User updated successfully!');
    }
       public function destroy($id)
    {
     DB::table('tb_user')->where('id',$id)->delete();
           return redirect()->route('index')->with('success', 'User updated successfully!');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    

    /**
     * Remove the specified resource from storage.
     */
 
}
