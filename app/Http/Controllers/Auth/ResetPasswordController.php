<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;

class ResetPasswordController extends Controller
{
    public function index(string $token, Request $request)
    {
        
        // dd($request->query('email')); 
        $email = $request->query('email');

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function store(ResetPasswordRequest $request)
    {
        $data = $request->validated();

        $status = Password::reset(
            $data,
            function ($user, $password) {
                $user->password = Hash::make($password);
                $user->save();


                // Aquí puedes agregar cualquier otra lógica que necesites después de restablecer la contraseña
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('success', 'Tu contraseña ha sido restablecida exitosamente.');
        } else {
            return back()->withErrors([
                'token' => 'El token de restablecimiento de contraseña es inválido o ha expirado.',
            ]);
        }

        // Aquí puedes agregar la lógica para restablecer la contraseña del usuario
        // Por ejemplo, buscar al usuario por correo electrónico y actualizar su contraseña

        return redirect()->route('login')->with('success', 'Tu contraseña ha sido restablecida exitosamente.');
    }
}
