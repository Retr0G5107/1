<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
        public function index()
    {
        //Llamada a la BD
        $users = User::all();

        // IMPORTANTE "compact('users')" es un truco para pasar la variable $users a la vista
        return view('users.index', compact('users'));
    }

    public function create()
    {
        return view('users.create');
    }
    //Validar datos a crear
    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6'
        ]);

        //Crear usuario
        User::create($validate);

        //Redirige hacia usuarios
        return redirect('/usuarios');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect('/usuarios');
    }
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));  
    }
    public function update(Request $request, User $user)
    {
        $validate = $request->validate([
        'name' => 'required|max:255',
        'email' => 'required|email|unique:users,email,' . $user -> id,
        ]);
        $user->update($validate);
        return redirect('/usuarios');
    }
}
