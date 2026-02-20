<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;    // Modelo de Usuarios
use App\Models\Product; // Modelo de Productos
use Illuminate\Support\Facades\Hash; // <--- CORREGIDO: Esta es la ruta correcta para encriptar contraseñas

class DashboardController extends Controller
{
    // 1. PANTALLA PRINCIPAL DEL DASHBOARD
    public function index()
    {
        $users = User::all();
        // También traemos productos para las estadísticas de las tarjetas
        $products = Product::all(); 
        return view('admin.dashboard', compact('users', 'products'));
    }

    // 2. LISTA DE USUARIOS (PERSONAL)
    public function users()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    // ==========================================
    // NUEVO: FUNCIONES PARA CREAR PERSONAL
    // ==========================================
    
    // Muestra el formulario vacío
    public function createUser()
    {
        return view('admin.users.create');
    }

    // Guarda los datos y la contraseña encriptada
    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|string'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password), // Protegemos la contraseña
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', '¡Nuevo personal registrado correctamente!');
    }
    // ==========================================

    // 3. LISTA DE PRODUCTOS
    public function products()
    {
        // Traemos todos los productos de la base de datos
        $products = Product::all(); 
        
        // Retornamos la vista
        return view('admin.products.index', compact('products'));
    }

    // 4. FORMULARIO DE EDICIÓN DE USUARIOS
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    // 5. GUARDAR CAMBIOS DE USUARIO
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Usuario actualizado correctamente.');
    }
}