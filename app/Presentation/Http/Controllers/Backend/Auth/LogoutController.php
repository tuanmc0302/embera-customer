<?php

namespace App\Presentation\Http\Controllers\Backend\Auth;

use App\Application\Auth\UseCases\LogoutBackendUser;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function __invoke(Request $request, LogoutBackendUser $logoutBackendUser): RedirectResponse
    {
        $logoutBackendUser->handle();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('backend.login');
    }
}
