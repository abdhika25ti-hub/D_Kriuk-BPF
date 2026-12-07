<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = User::orderByRaw("case role when 'owner' then 0 when 'kasir' then 1 else 2 end")
            ->orderBy('name')
            ->get();

        return view('owner.employees.index', compact('employees'));
    }

    public function create()
    {
        return view('owner.employees.form', ['employee' => new User(['role' => User::ROLE_KASIR, 'is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'max:50', Rule::unique('users', 'username')],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $data['email'] = ($data['email'] ?? null) ?: $data['username'].'@dkriuk.local';
        $data['is_active'] = true;

        User::create($data);

        return redirect()->route('owner.pegawai.index')->with('success', 'Akun '.$data['name'].' ditambahkan.');
    }

    public function edit(User $employee)
    {
        return view('owner.employees.form', compact('employee'));
    }

    public function update(Request $request, User $employee)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'alpha_dash', 'max:50', Rule::unique('users', 'username')->ignore($employee->id)],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($employee->id)],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($employee->role === User::ROLE_OWNER && $data['role'] !== User::ROLE_OWNER && $this->isLastActiveOwner($employee)) {
            return back()->withInput()->withErrors(['role' => 'Ini satu-satunya owner aktif. Role tidak bisa diubah.']);
        }

        $data['email'] = ($data['email'] ?? null) ?: $data['username'].'@dkriuk.local';

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $employee->update($data);

        return redirect()->route('owner.pegawai.index')->with('success', 'Akun '.$employee->name.' diperbarui.');
    }

    /** Akun tidak dihapus supaya riwayat transaksi dan stok tetap utuh. */
    public function toggle(Request $request, User $employee)
    {
        if ($employee->is_active) {
            if ($employee->is($request->user())) {
                return back()->with('error', 'Anda tidak bisa menonaktifkan akun yang sedang dipakai.');
            }

            if ($this->isLastActiveOwner($employee)) {
                return back()->with('error', 'Ini satu-satunya owner aktif. Akun tidak bisa dinonaktifkan.');
            }
        }

        $employee->update(['is_active' => ! $employee->is_active]);

        return back()->with('success', 'Akun '.$employee->name.($employee->is_active ? ' diaktifkan kembali.' : ' dinonaktifkan.'));
    }

    private function isLastActiveOwner(User $user): bool
    {
        return $user->role === User::ROLE_OWNER
            && $user->is_active
            && User::where('role', User::ROLE_OWNER)->where('is_active', true)->count() <= 1;
    }
}
