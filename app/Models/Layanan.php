<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Layanan extends Model {
    protected $fillable = ['nama','sla_hari','deskripsi'];
    public function permohonans() { return $this->hasMany(Permohonan::class); }
}
