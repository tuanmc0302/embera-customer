<?php

namespace App\Presentation\Http\Controllers\Backend\Auth;

use App\Application\Auth\UseCases\LoginBackendUser;
use App\Presentation\Http\Requests\Backend\Auth\LoginRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    public function __invoke(LoginRequest $request, LoginBackendUser $loginBackendUser): RedirectResponse
    {
        $user = $loginBackendUser->handle($request->toDto());

        if (! $user) {
            return back()
                ->withInput($request->safe()->only(['email', 'remember']))
                ->withErrors([
                    'email' => 'Thong tin dang nhap khong dung.',
                ]);
        }

        $request->session()->regenerate();

        return redirect()->route('backend.dashboard');
    }
}
