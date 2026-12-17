<?php

namespace Tests\Feature;

use App\Models\LogAudit;
use App\Models\Pengaduan;
use App\Models\Permohonan;
use Database\Seeders\ContohDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContohDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_data_keeps_the_audit_chain_intact_and_in_time_order(): void
    {
        $this->seed(ContohDataSeeder::class);

        $this->assertTrue(LogAudit::rantaiValid());
        $this->assertSame(9, Permohonan::count());
        $this->assertSame(4, Pengaduan::count());

        $waktu = LogAudit::orderBy('id')->pluck('created_at');
        $this->assertGreaterThan(20, $waktu->count());
        $this->assertEquals($waktu->sort()->values(), $waktu->values());
        $this->assertTrue($waktu->last()->lte(now()));

        $this->get(route('lacak', ['kode' => 'PRM-CONTOH01']))
            ->assertOk()
            ->assertSee('Selesai');
    }

    public function test_running_the_demo_seeder_twice_does_not_duplicate_data(): void
    {
        $this->seed(ContohDataSeeder::class);
        $this->seed(ContohDataSeeder::class);

        $this->assertSame(9, Permohonan::count());
        $this->assertTrue(LogAudit::rantaiValid());
    }
}
