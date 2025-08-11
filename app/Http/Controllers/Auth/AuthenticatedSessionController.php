<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider; 
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{

    public function create(): View
    {

        if (!session()->has('url.intended') && url()->previous() !== route('login')) {
            session(['url.intended' => url()->previous()]);
        }

        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate(); 
        $request->session()->regenerate(); 

        $user = $request->user(); 

        $defaultRedirect = $user->role === 'admin'
            ? route('admin.dashboard')
            : route('user.dashboard');

        return redirect()->intended($defaultRedirect);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('http://localhost:5173'); 
    }
}