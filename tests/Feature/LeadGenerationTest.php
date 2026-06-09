<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Lead;
use Tests\TestCase;

class LeadGenerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengunjung_dapat_mengirimkan_prospek_via_form_kontak()
    {
        $response = $this->post('/contact', [
            'name' => 'Andi',
            'email' => 'andi@perusahaan.com',
            'company_name' => 'PT Perusahaan',
            'message' => 'Kami butuh integrasi sistem legacy.'
        ]);

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('leads', [
            'email' => 'andi@perusahaan.com',
        ]);
    }
}
