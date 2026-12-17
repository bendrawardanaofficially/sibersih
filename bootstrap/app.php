<?php
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(web: __DIR__.'/../routes/web.php', commands: __DIR__.'/../routes/console.php', health: '/up')
    ->withMiddleware(function (Middleware $m) {
        $m->alias(['role' => \App\Http\Middleware\RoleMiddleware::class]);
        $m->appendToGroup('web', \App\Http\Middleware\SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $e) {
        // jangan pernah menyimpan data sensitif ke flash/session saat validasi gagal
        $e->dontFlash(['password','password_confirmation','current_password','nik']);
        // 419 = sesi/CSRF kedaluwarsa → kembali ke form dengan pesan ramah (data non-sensitif dipertahankan)
        $e->render(function (HttpExceptionInterface $x, $req) {
            if ($x->getStatusCode() === 419 && !$req->expectsJson()) {
                return redirect()->back()->withInput($req->except('password','password_confirmation','nik','_token'))
                    ->withErrors(['sistem'=>'Sesi formulir kedaluwarsa. Silakan kirim ulang.']);
            }
        });
    })->create();
