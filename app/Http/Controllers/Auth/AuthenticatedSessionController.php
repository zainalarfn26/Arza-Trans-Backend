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
        // Jangan simpan URL landing page sebagai intended redirect
        $previousUrl = url()->previous();
        $isLandingPage = str_contains($previousUrl, 'localhost:5173') || 
                         str_contains($previousUrl, '5173') ||
                         $previousUrl === url('/');
        
        if (!session()->has('url.intended') && 
            $previousUrl !== route('login') && 
            !$isLandingPage) {
            session(['url.intended' => $previousUrl]);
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

        // Hapus intended URL jika mengarah ke landing page
        $intendedUrl = session('url.intended');
        if ($intendedUrl && (str_contains($intendedUrl, 'localhost:5173') || str_contains($intendedUrl, '5173'))) {
            session()->forget('url.intended');
        }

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