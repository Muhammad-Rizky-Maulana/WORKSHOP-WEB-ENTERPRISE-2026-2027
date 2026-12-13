<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    // Menampilkan daftar pelanggan dan fitur pencarian
    public function index(Request $request)
    {
        $search = $request->input('search');

        $customers = Customer::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'search'));
    }

    // Menampilkan form tambah pelanggan
    public function create()
    {
        return view('admin.customers.create');
    }

    // Menyimpan data pelanggan sekaligus membuat akun login
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],

            'phone' => ['nullable', 'string', 'max:20'],

            'email' => [
                'required',
                'email',
                'max:100',
                'unique:users,email',
            ],

            'address' => ['nullable', 'string', 'max:500'],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'email.required' => 'Email wajib diisi untuk akun login.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan untuk akun login.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        DB::transaction(function () use ($validated) {
            // Simpan atau perbarui profil pelanggan ke tabel customers
            Customer::updateOrCreate(
                ['email' => $validated['email']],
                [
                    'name' => $validated['name'],
                    'phone' => $validated['phone'] ?? null,
                    'address' => $validated['address'] ?? null,
                ]
            );

            // Buat akun login di tabel users
            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'pelanggan',
            ]);
        });

        return redirect()
            ->route('admin.customers.index')
            ->with(
                'success',
                'Pelanggan berhasil ditambahkan. Akun login sudah dibuat.'
            );
    }

    // Menampilkan form edit pelanggan
    public function edit(Customer $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    // Memperbarui data pelanggan
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:100'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        $customer->update($validated);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    // Menghapus pelanggan yang tidak memiliki pesanan
    public function destroy(Customer $customer)
    {
        if ($customer->orders()->exists()) {
            return redirect()
                ->route('admin.customers.index')
                ->with(
                    'error',
                    'Pelanggan tidak dapat dihapus karena memiliki riwayat pesanan.'
                );
        }

        $customer->delete();

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
