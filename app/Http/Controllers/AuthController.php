<?php
namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function chooseLogin()
    {
        return view('auth.choose');
    }

    public function showLogin(Request $request, string $role)
    {
        $roles = ['pemilik', 'admin', 'kasir', 'pelanggan'];

        if (!in_array($role, $roles, true)) {
            return redirect()->route('login');
        }

        $mode = $request->query('mode', 'login');

        if (!in_array($mode, ['login', 'register'], true)) {
            $mode = 'login';
        }

        if ($mode === 'register' && $role !== 'pelanggan') {
            return redirect()->route('login.role', ['role' => $role]);
        }

        return view('auth.login', compact('role', 'mode'));
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'role' => ['required', 'in:pemilik,admin,kasir,pelanggan'],
        ]);

        $credentials = [
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
        ];

        if (!Auth::attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'email' => 'Email, password, atau jenis akun tidak sesuai.',
                ])
                ->withInput($request->only('email'));
        }

        $request->session()->regenerate();

        $user = Auth::user();

        if (in_array($user->role, ['admin', 'pemilik', 'kasir'], true)) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'pelanggan') {
            return redirect()->route('home');
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'address.required' => 'Alamat wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        DB::transaction(function () use ($validated) {
            Customer::updateOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                ]
            );

            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'pelanggan',
            ]);
        });

        return redirect()->route('login.role', [
            'role' => 'pelanggan',
        ])
            ->with('success', 'Pendaftaran berhasil. Silakan login menggunakan akun Anda.')
            ->with('registered_email', $validated['email']);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
