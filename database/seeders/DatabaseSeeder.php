<?php
namespace Database\Seeders;
use App\Models\{Layanan, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        foreach ([['KTP Elektronik',14],['Kartu Keluarga',7],['Akta Kelahiran',10],['Izin Usaha Mikro (NIB)',5],['Surat Keterangan Domisili',3]] as [$n,$h])
            Layanan::firstOrCreate(['nama'=>$n],['sla_hari'=>$h]);
        // GANTI kata sandi ini segera setelah login pertama!
        foreach ([['Admin Inspektorat','admin@sibersih.test','admin','3201010101010001'],['Petugas Layanan','petugas@sibersih.test','petugas','3201010101010002']] as [$n,$e,$r,$nik])
            User::firstOrCreate(['email'=>$e],['name'=>$n,'role'=>$r,'password'=>'GantiSegera#2026','nik'=>$nik,'nik_hash'=>User::hashNik($nik)]);
    }
}
