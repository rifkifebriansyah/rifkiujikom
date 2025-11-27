<?php

namespace App\Http\Controllers;
use App\Models\Admin;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $admin = Admin::all();
        return view('admin.index',compact('admin'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{

    return view('admin.create');
}


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
        'nama_admin'=> 'required|max:45',
        'username'=> 'required|max:45',
        'password' => 'required',
        'email'=> 'required|email|unique:users,email',

            ]
         );

         Admin::create([
        'nama_admin'=> $request->nama_admin ,
        'username'=> $request->username ,
        'password' => bcrypt ($request->password),
        'email'=> $request->email,

            ]);

            return redirect()->route('admin.index')->with('success', 'Data berhasil ditambah');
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
        $admin = Admin::find($id);
        return view('admin.edit', compact('admin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
{
    $request->validate([
        'nama_admin' => 'required|max:45',
        'username' => 'required|max:45',
        'email'=> 'required|email',
        // Password boleh opsional kalau gak mau ganti
    ]);

    $admin = Admin::findOrFail($id);

    $admin->update([
        'nama_admin' => $request->nama_admin,
        'username' => $request->username,
        'password' => bcrypt($request->password),
        'email' => $request->email
    ]);

    return redirect()->route('admin.index')->with('success','Data Berhasil di edit');
}

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $admin = Admin::find($id);
        $admin->delete();
        return redirect()->route('admin.index')->with('succes', 'Data berhasil di hapus');
    }
}
