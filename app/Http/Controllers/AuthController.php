<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\Aman;
use App\Models\LogAudit;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    private const SYARAT_SANDI = 'Kata sandi min. 10 karakter dengan huruf besar, huruf kecil, angka, dan simbol.';

    use Aman;

    public function formLogin()
    {
        return view('auth.login');
    }

    public function formDaftar()
    {
        return view('auth.register');
    }

    public function daftar(Request $r)
    {
        return $this->coba(fn () => $this->buatAkun($r), 'Pendaftaran gagal diproses.');
    }

    private function buatAkun(Request $r)
    {
        $d = $r->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:150', 'unique:users,email'],
            'nik' => ['required', 'digits:16', 'regex:/^(1[1-9]|[2-9][0-9])\d{14}$/', function ($a, $v, $fail) {
                if (User::where('nik_hash', User::hashNik($v))->exists()) {
                    $fail('NIK sudah terdaftar.');
                }
            }],
            'password' => ['required', 'confirmed', Password::min(10)->mixedCase()->numbers()->symbols()],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.regex' => 'Format NIK tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min' => self::SYARAT_SANDI,
            'password.password.mixed' => self::SYARAT_SANDI,
            'password.password.numbers' => self::SYARAT_SANDI,
            'password.password.symbols' => self::SYARAT_SANDI,
        ]);

        $u = User::create(['name' => $d['name'], 'email' => $d['email'], 'password' => $d['password'],
            'role' => 'warga', 'nik' => $d['nik'], 'nik_hash' => User::hashNik($d['nik'])]);
        Auth::login($u);
        $r->session()->regenerate();
        LogAudit::catat('akun.daftar', 'Akun warga baru terdaftar');

        return redirect()->intended(route('permohonan.index'))->with('ok', 'Akun berhasil dibuat.');
    }

    public function masuk(Request $r)
    {
        $c = $r->validate(
            ['email' => ['required', 'email'], 'password' => ['required', 'string']],
            ['email.required' => 'Email wajib diisi.', 'email.email' => 'Format email tidak valid.', 'password.required' => 'Kata sandi wajib diisi.']
        );
        if (! Auth::attempt($c)) {
            return back()->withErrors(['email' => 'Email atau kata sandi salah.'])->onlyInput('email');
        }
        $r->session()->regenerate();
        LogAudit::catat('akun.masuk', 'Login berhasil');

        return redirect()->intended(route('permohonan.index'));
    }

    public function keluar(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
