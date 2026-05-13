<?php

namespace Tests\Feature;

use App\Models\Lansia;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class LansiaTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test halaman data lansia tampil
     */
    public function test_index_page_can_be_accessed()
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)
            ->get('/lansia');

        $response->assertStatus(200);
    }

    /**
     * Test tambah data lansia
     */
    public function test_user_can_create_lansia()
    {
        $user = User::factory()->create(['role' => 'admin']);

        $response = $this->actingAs($user)->post('/lansia/store', [
            'nama' => 'Budi Santoso',
            'nik' => '1234567890123456',
            'tanggal_lahir' => '1950-10-10',
            'umur' => 75,
            'alamat' => 'Denpasar',
            'latitude' => '-8.6705',
            'longitude' => '115.2126',
            'status' => 'Aktif',
        ]);

        $response->assertRedirect('/lansia');

        $this->assertDatabaseHas('lansias', [
            'nama' => 'Budi Santoso',
            'nik' => '1234567890123456',
        ]);
    }

    /**
     * Test edit data lansia
     */
    public function test_user_can_update_lansia()
    {
        $user = User::factory()->create(['role' => 'admin']);

        $lansia = Lansia::factory()->create([
            'uuid' => Str::uuid(),
            'nama' => 'Nama Lama'
        ]);

        $response = $this->actingAs($user)->post('/lansia/update/' . $lansia->uuid, [
            'nama' => 'Nama Baru',
            'nik' => $lansia->nik,
            'tanggal_lahir' => $lansia->tanggal_lahir,
            'umur' => $lansia->umur,
            'alamat' => $lansia->alamat,
            'latitude' => $lansia->latitude,
            'longitude' => $lansia->longitude,
            'status' => $lansia->status,
        ]);

        $response->assertRedirect('/lansia');

        $this->assertDatabaseHas('lansias', [
            'nama' => 'Nama Baru'
        ]);
    }

    /**
     * Test hapus data lansia
     */
    public function test_user_can_delete_lansia()
    {
        $user = User::factory()->create(['role' => 'admin']);

        $lansia = Lansia::factory()->create([
            'uuid' => Str::uuid()
        ]);

        $response = $this->actingAs($user)->delete('/lansia/delete/' . $lansia->uuid);

        $response->assertRedirect('/lansia');

        $this->assertDatabaseMissing('lansias', [
            'uuid' => $lansia->uuid
        ]);
    }

    /**
     * Test pencarian data lansia
     */
    public function test_search_lansia()
    {
        $user = User::factory()->create(['role' => 'admin']);

        Lansia::factory()->create([
            'nama' => 'Siti Aminah',
            'nik' => '1111111111111111'
        ]);

        $response = $this->actingAs($user)->get('/lansia?search=Siti');

        $response->assertStatus(200);

        $response->assertSee('Siti Aminah');
    }
}
