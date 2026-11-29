<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\ForgotPasswordRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function index()
    {
        return view('auth.forgot-password');
    }

    public function store(ForgotPasswordRequest $request)
    {

        Password::sendResetLink([
            'email' => $request->input('email'),
        ]);

        

        return back()->with('success', 'Se ha enviado un enlace de restablecimiento de contraseña a tu correo electrónico.');
    }
}
