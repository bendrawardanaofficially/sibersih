<?php
namespace App\Http\Controllers\Concerns;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

/** Eksekusi aman: validasi/otorisasi/HTTP diteruskan; error lain dicatat (tanpa data pribadi) & ditampilkan dengan kode referensi. */
trait Aman {
    protected function coba(callable $fn, string $pesan) {
        try {
            return $fn();
        } catch (ValidationException|AuthorizationException|HttpExceptionInterface $e) {
            throw $e; // ditangani Laravel (422/403/404 dst.)
        } catch (Throwable $e) {
            $ref = strtoupper(Str::random(8));
            Log::error("[{$ref}] {$pesan}", [ // sengaja TIDAK mencatat input pengguna (NIK, uraian, dll.)
                'user_id'=>auth()->id(), 'rute'=>request()->route()?->getName(),
                'jenis'=>get_class($e), 'pesan'=>$e->getMessage(), 'berkas'=>basename($e->getFile()).':'.$e->getLine(),
            ]);
            return back()->withInput(request()->except('password','password_confirmation','nik','lampiran'))
                ->withErrors(['sistem'=>"{$pesan} Silakan coba lagi. Jika berulang, hubungi admin dengan kode referensi: {$ref}"]);
        }
    }
}
