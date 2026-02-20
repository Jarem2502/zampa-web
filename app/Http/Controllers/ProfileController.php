<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage; // <-- IMPORTANTE: Agregamos esto para manejar archivos
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Muestra el formulario de perfil del usuario.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Actualiza la información del perfil del usuario.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        
        // Llenamos el modelo con los datos validados (Nombre y Email)
        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        // --- LÓGICA DE LA FOTO DE PERFIL (AVATAR) ---
        if ($request->hasFile('avatar')) {
            // 1. Si el usuario ya tiene una foto guardada, la borramos para no llenar el servidor
            if ($user->avatar) {
                Storage::disk('public')->delete($user->avatar);
            }

            // 2. Guardamos el nuevo archivo en la carpeta 'avatars' dentro de 'storage/app/public'
            $path = $request->file('avatar')->store('avatars', 'public');
            
            // 3. Guardamos la ruta del archivo en la base de datos
            $user->avatar = $path;
        }

        $user->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Elimina la cuenta del usuario.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        // Si el usuario tiene una foto, la borramos antes de eliminar su cuenta
        if ($user->avatar) {
            Storage::disk('public')->delete($user->avatar);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}