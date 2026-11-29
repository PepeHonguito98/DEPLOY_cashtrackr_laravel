<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use Inertia\Inertia;

class UpdateProfileController extends Controller
{
    public function edit()
    {
        return Inertia::render('settings/UpdateProfile');
    }

    public function update(UpdateProfileRequest $request)
    {
        $user = $request->user();
        $user->update($request->validated());

        return back()->with('success', 'Perfil actualizado exitosamente.');
    }
}
