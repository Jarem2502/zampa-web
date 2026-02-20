<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Table;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index() {
        $tables = Table::orderBy('id', 'asc')->get();
        return view('admin.tables.index', compact('tables'));
    }

    public function create() {
        return view('admin.tables.create');
    }

    public function store(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1'
        ]);

        Table::create([
            'name' => $request->name,
            'capacity' => $request->capacity,
            'status' => 'disponible' // Por defecto siempre nacen disponibles
        ]);

        return redirect()->route('admin.tables.index')->with('success', 'Mesa agregada a Zampa.');
    }

    public function edit($id) {
        $table = Table::findOrFail($id);
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, $id) {
        $table = Table::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer|min:1',
            'status' => 'required|string'
        ]);

        $table->update($request->all());

        return redirect()->route('admin.tables.index')->with('success', 'Mesa actualizada correctamente.');
    }

    // ¡LA MAGIA! Esta función cambia el estado con un solo clic
    public function toggleStatus($id) {
        $table = Table::findOrFail($id);
        
        if ($table->status === 'disponible') {
            $table->status = 'ocupado';
        } else {
            $table->status = 'disponible';
        }
        
        $table->save();

        return redirect()->back()->with('success', 'Estado de la mesa actualizado.');
    }

    public function destroy($id) {
        $table = Table::findOrFail($id);
        $table->delete();
        return redirect()->route('admin.tables.index')->with('success', 'Mesa eliminada.');
    }
}