<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User; // <-- Memanggil model User

class SiakadTest extends TestCase
{
    // Mengaktifkan fitur reset database sementara khusus untuk robot
    use RefreshDatabase; 

    // Test 1: Yang sudah kamu buat tadi
    public function test_halaman_depan_siakad_berhasil_dibuka()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    // Test 2: Simulasi Login
    public function test_admin_bisa_login_dengan_data_yang_benar()
    {
        // 1. ARRANGE (Siapkan): Kita buat 1 user palsu bernama Admin
        $user = User::factory()->create([
            'name' => 'Administrator',
            'email' => 'admin@uniska.ac.id',
            'password' => bcrypt('rahasia123'),
            'role' => 'admin',
        ]);

        // 2. ACT (Lakukan): Robot mencoba mengirim data login (POST) ke halaman /login
        $response = $this->post('/login', [
            'email' => 'admin@uniska.ac.id',
            'password' => 'rahasia123',
        ]);

        // 3. ASSERT (Pastikan): Robot mengecek apakah dia berhasil dialihkan (redirect) ke halaman dashboard
        $response->assertRedirect('/dashboard');
        
        // Memastikan bahwa sistem mengenali robot ini sudah berstatus "Login" (Authenticated)
        $this->assertAuthenticatedAs($user);
    }

    // Test 3: Simulasi Gagal Login (Negative Testing)
    public function test_user_tidak_bisa_login_dengan_password_salah()
    {
        // 1. ARRANGE: Buat akun admin yang sah
        $user = User::factory()->create([
            'email' => 'admin@uniska.ac.id',
            'password' => bcrypt('rahasia123'),
        ]);

        // 2. ACT: Robot mencoba ngeyel login pakai password yang salah
        $response = $this->post('/login', [
            'email' => 'admin@uniska.ac.id',
            'password' => 'password_ngawur_12345',
        ]);

        // 3. ASSERT: Pastikan robot ditolak!
        // Memastikan statusnya masih menjadi "Guest" (Tamu), bukan Authenticated
        $this->assertGuest();
        
        // Memastikan sistem mengembalikan pesan error (biasanya error di kolom 'email' atau redirect kembali)
        $response->assertSessionHasErrors();
    }
}