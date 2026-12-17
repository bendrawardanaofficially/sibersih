<?php
namespace App\Models;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable {
    use Notifiable;
    protected $fillable = ['name','email','password','role','nik','nik_hash'];
    protected $hidden = ['password','remember_token','nik','nik_hash'];
    protected function casts(): array {
        return ['email_verified_at'=>'datetime','password'=>'hashed','nik'=>'encrypted'];
    }
    public static function hashNik(string $nik): string { return hash_hmac('sha256', $nik, config('app.key')); }
    public function isStaf(): bool { return in_array($this->role, ['petugas','admin'], true); }
    public function nikTersamar(): string { $n = $this->nik; return $n ? substr($n,0,4).str_repeat('•',10).substr($n,-2) : '-'; }
}
