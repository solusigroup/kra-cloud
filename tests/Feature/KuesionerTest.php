<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Kuesioner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KuesionerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test public pages.
     */
    public function test_public_pages_and_guest_access(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        $response = $this->get('/login');
        $response->assertStatus(200);

        $response = $this->get('/register');
        $response->assertStatus(200);
    }

    /**
     * Test respondent registration.
     */
    public function test_respondent_registration(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@ubs.ac.id',
        ]);

        $response->assertRedirect(route('kuesioner.create'));
        $this->assertDatabaseHas('users', [
            'name' => 'Budi Santoso',
            'email' => 'budi@ubs.ac.id',
            'role' => 'respondent',
        ]);
        $this->assertTrue(auth()->check());
    }

    /**
     * Test respondent login.
     */
    public function test_respondent_login_by_email(): void
    {
        $user = User::create([
            'name' => 'Ani Wijaya',
            'email' => 'ani@ubs.ac.id',
            'role' => 'respondent',
        ]);

        $response = $this->post('/login', [
            'email' => 'ani@ubs.ac.id',
        ]);

        $response->assertRedirect(route('kuesioner.create'));
        $this->assertTrue(auth()->check());
        $this->assertEquals($user->id, auth()->id());
    }

    /**
     * Test questionnaire submission.
     */
    public function test_kuesioner_submission(): void
    {
        $user = User::create([
            'name' => 'Candra',
            'email' => 'candra@ubs.ac.id',
            'role' => 'respondent',
        ]);

        $this->actingAs($user);

        $payload = [
            'jenis_kelamin' => 'Laki-laki',
            'semester' => 'Semester 3 sampai 4',
            'mahasiswa_akuntansi' => 'Ya',
            'pernah_belajar_manual' => 'Ya',
            'pernah_pakai_cloud' => 'Ya',
            'aplikasi_cloud_used' => ['Accurate Online', 'Zahir Online'],
            'frekuensi_cloud' => 'Sering',
            
            'penutup_metode' => 'Praktikum langsung di laboratorium komputer',
            'penutup_kendala' => 'Jaringan internet tidak stabil',
            'penutup_dukungan' => 'Bimbingan langsung dari dosen',
        ];

        // 55 Likert questions (C to I)
        for ($i = 1; $i <= 8; $i++) $payload["c_$i"] = 4;
        for ($i = 1; $i <= 8; $i++) $payload["d_$i"] = 3;
        for ($i = 1; $i <= 8; $i++) $payload["e_$i"] = 5;
        for ($i = 1; $i <= 9; $i++) $payload["f_$i"] = 4;
        for ($i = 1; $i <= 8; $i++) $payload["g_$i"] = 4;
        for ($i = 1; $i <= 9; $i++) $payload["h_$i"] = 3;
        for ($i = 1; $i <= 5; $i++) $payload["i_$i"] = 4;

        $response = $this->post('/kuesioner', $payload);

        $response->assertRedirect(route('kuesioner.thanks'));
        $this->assertDatabaseHas('kuesioners', [
            'user_id' => $user->id,
            'semester' => 'Semester 3 sampai 4',
            'jenis_kelamin' => 'Laki-laki',
            'mahasiswa_akuntansi' => 'Ya',
        ]);

        // Verify JSON encoding of aplikasi_cloud_used
        $kuesioner = Kuesioner::where('user_id', $user->id)->first();
        $this->assertContains('Accurate Online', $kuesioner->aplikasi_cloud_used);
        $this->assertContains('Zahir Online', $kuesioner->aplikasi_cloud_used);

        // Cannot submit twice
        $responseDouble = $this->post('/kuesioner', $payload);
        $responseDouble->assertRedirect(route('kuesioner.thanks'));
        $responseDouble->assertSessionHas('error');
    }

    /**
     * Test admin restrictions.
     */
    public function test_admin_dashboard_restrictions(): void
    {
        $user = User::create([
            'name' => 'Budi',
            'email' => 'budi@ubs.ac.id',
            'role' => 'respondent',
        ]);

        $this->actingAs($user);

        // Try accessing admin dashboard
        $response = $this->get('/admin');
        $response->assertStatus(403);
    }

    /**
     * Test admin features.
     */
    public function test_admin_features(): void
    {
        $admin = User::create([
            'name' => 'Admin Kurniawan',
            'email' => 'kurniawan.se@gmail.com',
            'password' => bcrypt('admin123'),
            'role' => 'superadmin',
        ]);

        $respondent = User::create([
            'name' => 'Dina',
            'email' => 'dina@ubs.ac.id',
            'role' => 'respondent',
        ]);

        $respondent2 = User::create([
            'name' => 'Eko',
            'email' => 'eko@ubs.ac.id',
            'role' => 'respondent',
        ]);

        // Create questionnaire record 1
        $kuesioner = new Kuesioner();
        $kuesioner->user_id = $respondent->id;
        $kuesioner->jenis_kelamin = 'Perempuan';
        $kuesioner->semester = 'Semester 1 sampai 2';
        $kuesioner->mahasiswa_akuntansi = 'Ya';
        $kuesioner->pernah_belajar_manual = 'Ya';
        $kuesioner->pernah_pakai_cloud = 'Ya';
        $kuesioner->aplikasi_cloud_used = ['Zahir Online'];
        $kuesioner->frekuensi_cloud = 'Kadang-kadang';
        $kuesioner->penutup_metode = 'Kombinasi teori dan praktik';
        $kuesioner->penutup_kendala = 'Kurang memahami fitur aplikasi';
        $kuesioner->penutup_dukungan = 'Modul atau panduan tertulis';
        
        for ($i = 1; $i <= 8; $i++) $kuesioner["c_$i"] = 4;
        for ($i = 1; $i <= 8; $i++) $kuesioner["d_$i"] = 4;
        for ($i = 1; $i <= 8; $i++) $kuesioner["e_$i"] = 4;
        for ($i = 1; $i <= 9; $i++) $kuesioner["f_$i"] = 4;
        for ($i = 1; $i <= 8; $i++) $kuesioner["g_$i"] = 4;
        for ($i = 1; $i <= 9; $i++) $kuesioner["h_$i"] = 4;
        for ($i = 1; $i <= 5; $i++) $kuesioner["i_$i"] = 4;
        $kuesioner->save();

        // Create questionnaire record 2
        $kuesioner2 = new Kuesioner();
        $kuesioner2->user_id = $respondent2->id;
        $kuesioner2->jenis_kelamin = 'Laki-laki';
        $kuesioner2->semester = 'Semester 5 sampai 6';
        $kuesioner2->mahasiswa_akuntansi = 'Ya';
        $kuesioner2->pernah_belajar_manual = 'Ya';
        $kuesioner2->pernah_pakai_cloud = 'Ya';
        $kuesioner2->aplikasi_cloud_used = ['Accurate Online', 'MYOB berbasis online'];
        $kuesioner2->frekuensi_cloud = 'Sering';
        $kuesioner2->penutup_metode = 'Praktikum langsung di laboratorium komputer';
        $kuesioner2->penutup_kendala = 'Jaringan internet tidak stabil';
        $kuesioner2->penutup_dukungan = 'Bimbingan langsung dari dosen';

        for ($i = 1; $i <= 8; $i++) $kuesioner2["c_$i"] = 5;
        for ($i = 1; $i <= 8; $i++) $kuesioner2["d_$i"] = 3;
        for ($i = 1; $i <= 8; $i++) $kuesioner2["e_$i"] = 5;
        for ($i = 1; $i <= 9; $i++) $kuesioner2["f_$i"] = 4;
        for ($i = 1; $i <= 8; $i++) $kuesioner2["g_$i"] = 3;
        for ($i = 1; $i <= 9; $i++) $kuesioner2["h_$i"] = 2;
        for ($i = 1; $i <= 5; $i++) $kuesioner2["i_$i"] = 5;
        $kuesioner2->save();

        $this->actingAs($admin);

        // Access dashboard
        $response = $this->get('/admin');
        $response->assertStatus(200);
        $response->assertSee('dina@ubs.ac.id');
        $response->assertSee('eko@ubs.ac.id');
        $response->assertSee('Semester 1 sampai 2');

        // Access detail
        $response = $this->get("/admin/show/{$kuesioner->id}");
        $response->assertStatus(200);
        $response->assertSee('Dina');

        // Access Analysis
        $response = $this->get('/admin/analysis');
        $response->assertStatus(200);
        $response->assertSee('Analisis Data');
        $response->assertSee('Reliabilitas Instrumen');
        
        // Access CSV Export
        $response = $this->get('/admin/export');
        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        // Delete records
        $response = $this->delete("/admin/destroy/{$kuesioner->id}");
        $response->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('kuesioners', ['id' => $kuesioner->id]);

        $response2 = $this->delete("/admin/destroy/{$kuesioner2->id}");
        $response2->assertRedirect(route('admin.dashboard'));
        $this->assertDatabaseMissing('kuesioners', ['id' => $kuesioner2->id]);
    }
}
