<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BerkasTambahan extends Model {
    protected $fillable = ['permohonan_id','path','nama'];
    public function permohonan() { return $this->belongsTo(Permohonan::class); }
}