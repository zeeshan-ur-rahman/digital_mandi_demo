<?php

namespace App\Http\Controllers;

use App\Models\FarmerProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate($this->registrationRules($request));

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'password_hash' => Hash::make($data['password']),
                'mobile' => $data['mobile'],
                'address' => $data['address'],
                'city' => $data['city'],
                'province' => $data['province'],
                'role' => $data['role'],
                'account_status' => 'active',
            ]);

            if ($user->role === 'farmer') {
                FarmerProfile::create([
                    'user_id' => $user->user_id,
                    'farm_name' => $data['farm_name'],
                    'farm_location' => $data['farm_location'],
                    'crop_type' => $data['crop_type'],
                ]);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Your Digital Mandi account has been created successfully.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password_hash)) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'The email address or password is incorrect.']);
        }

        if ($user->account_status !== 'active') {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'This account is '.$user->account_status.'. Please contact the administrator.']);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with('success', 'Welcome back, '.$user->full_name.'.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'You have been logged out safely.');
    }

    public function showRecovery()
    {
        return view('auth.recovery');
    }

    public function recover(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'mobile' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', 'min:8', 'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
        ], [
            'password.regex' => 'The password must contain upper-case, lower-case, and numeric characters.',
        ]);

        $user = User::where('email', $data['email'])->where('mobile', $data['mobile'])->first();
        if (!$user) {
            return back()->withErrors(['email' => 'The email address and mobile number do not match an account.']);
        }

        $user->update(['password_hash' => Hash::make($data['password'])]);

        return redirect()->route('login')->with('success', 'Password updated. You can now log in.');
    }

    private function registrationRules(Request $request): array
    {
        return [
            'full_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')],
            'mobile' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', 'min:8', 'regex:/[a-z]/', 'regex:/[A-Z]/', 'regex:/[0-9]/'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'role' => ['required', Rule::in(['farmer', 'buyer'])],
            'farm_name' => [Rule::requiredIf($request->input('role') === 'farmer'), 'nullable', 'string', 'max:150'],
            'farm_location' => [Rule::requiredIf($request->input('role') === 'farmer'), 'nullable', 'string', 'max:255'],
            'crop_type' => [Rule::requiredIf($request->input('role') === 'farmer'), 'nullable', 'string', 'max:100'],
        ];
    }
}
