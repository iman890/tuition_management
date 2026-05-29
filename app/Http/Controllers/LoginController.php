<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LoginController extends Controller
{
    /** Show signup form */
    public function signup()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('signup');
    }

    /** Store new user account */
    public function signupStore(Request $request)
    {
        $validated = $request->validate([
            'ic' => ['required', 'string', 'max:20', 'unique:users,ic'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['staff', 'student'])],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'ic.required' => 'IC number is required.',
            'ic.unique' => 'This IC number is already registered.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'password.confirmed' => 'Password confirmation does not match.',
        ]);

        $user = User::create([
            'ic' => $validated['ic'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => $validated['password'],
        ]);

        Auth::login($user);

        return $this->redirectByRole($user)
            ->with('success', 'Account created successfully. Welcome to QuickSmart!');
    }

    /** Show login form */
    public function login()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('login');
    }

    /** Authenticate user and redirect by role */
    public function loginStore(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email is required.',
            'password.required' => 'Password is required.',
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return $this->redirectByRole(Auth::user())
                ->with('success', 'Login successful. Welcome back!');
        }

        return back()->withInput($request->only('email'))
            ->with('error', 'Invalid email or password.');
    }

    /** Logout current user */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out.');
    }

    /** Redirect staff to /home, student to /dashboard */
    private function redirectByRole(User $user)
    {
        if ($user->isStaff()) {
            return redirect()->route('home');
        }

        return redirect()->route('dashboard');
    }
}
