@extends('layouts.staff')
@section('title', $employee->exists ? 'Edit Pegawai' : 'Tambah Pegawai')

@section('content')
    <div class="page-head">
        <div>
            <h1>{{ $employee->exists ? 'Edit pegawai' : 'Tambah pegawai' }}</h1>
            <p>Pegawai login dengan username atau email dan password ini.</p>
        </div>
    </div>

    <section class="card" style="max-width:720px">
        <form method="POST"
            action="{{ $employee->exists ? route('owner.pegawai.update', $employee) : route('owner.pegawai.store') }}"
            class="form">
            @csrf
            @if ($employee->exists) @method('PUT') @endif

            <div class="row">
                <div class="field">
                    <label for="name">Nama lengkap</label>
                    <input class="input" type="text" id="name" name="name" maxlength="100" value="{{ old('name', $employee->name) }}" required>
                    @error('name') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="role">Role</label>
                    <select class="input" id="role" name="role" required>
                        @foreach (\App\Models\User::ROLES as $key => $label)
                            <option value="{{ $key }}" @selected(old('role', $employee->role) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('role') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <label for="username">Username</label>
                    <input class="input" type="text" id="username" name="username" maxlength="50" autocomplete="off"
                        value="{{ old('username', $employee->username) }}" required>
                    @error('username') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="email">Email (opsional)</label>
                    <input class="input" type="email" id="email" name="email" maxlength="255" autocomplete="off"
                        value="{{ old('email', str_ends_with((string) $employee->email, '@dkriuk.local') ? '' : $employee->email) }}">
                    @error('email') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="field">
                    <label for="password">{{ $employee->exists ? 'Password baru' : 'Password' }}</label>
                    <input class="input" type="password" id="password" name="password" minlength="8" autocomplete="new-password"
                        @unless ($employee->exists) required @endunless>
                    <div class="hint">{{ $employee->exists ? 'Kosongkan jika tidak ingin mengubah password.' : 'Minimal 8 karakter.' }}</div>
                    @error('password') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label for="password_confirmation">Ulangi password</label>
                    <input class="input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                </div>
            </div>

            <div style="display:flex; gap:10px; flex-wrap:wrap">
                <button type="submit" class="btn btn-primary">{{ $employee->exists ? 'Simpan perubahan' : 'Tambah pegawai' }}</button>
                <a href="{{ route('owner.pegawai.index') }}" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </section>
@endsection
