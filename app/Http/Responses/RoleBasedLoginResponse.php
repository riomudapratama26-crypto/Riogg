<?php

namespace App\Http\Responses;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Laravel\Fortify\Contracts\LoginResponse;

class RoleBasedLoginResponse implements LoginResponse
{
    /**
     * @param  Request  $request
     */
    public function toResponse(mixed $request): RedirectResponse
    {
        $destination = $request->user()?->role?->canManageContent()
            ? route('admin.dashboard')
            : route('home');

        return Redirect::intended($destination);
    }
}
