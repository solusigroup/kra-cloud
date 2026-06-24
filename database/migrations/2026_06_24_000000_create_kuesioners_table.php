<?php
 
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kuesioners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();

            // Identitas Responden (Section B) - 7 fields
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            $table->enum('semester', [
                'Semester 1 sampai 2',
                'Semester 3 sampai 4',
                'Semester 5 sampai 6',
                'Semester 7 ke atas'
            ]);
            $table->enum('mahasiswa_akuntansi', ['Ya', 'Tidak']);
            $table->enum('pernah_belajar_manual', ['Ya', 'Tidak']);
            $table->enum('pernah_pakai_cloud', ['Ya', 'Tidak']);
            $table->json('aplikasi_cloud_used')->nullable();
            $table->enum('frekuensi_cloud', [
                'Sangat sering',
                'Sering',
                'Kadang-kadang',
                'Jarang',
                'Tidak pernah'
            ]);

            // Likert Scale Items (Sections C to I)
            // Section C: Pengalaman terhadap Pencatatan Manual dan Cloud Accounting (8 item)
            for ($i = 1; $i <= 8; $i++) $table->integer("c_$i");

            // Section D: Dampak Cloud Accounting terhadap Pola Belajar Mahasiswa (8 item)
            for ($i = 1; $i <= 8; $i++) $table->integer("d_$i");

            // Section E: Pemahaman Mahasiswa terhadap Siklus Akuntansi (8 item)
            for ($i = 1; $i <= 8; $i++) $table->integer("e_$i");

            // Section F: Resistensi terhadap Penggunaan Cloud Accounting (9 item)
            for ($i = 1; $i <= 9; $i++) $table->integer("f_$i");

            // Section G: Adaptasi terhadap Penggunaan Cloud Accounting (8 item)
            for ($i = 1; $i <= 8; $i++) $table->integer("g_$i");

            // Section H: Persepsi terhadap Fleksibilitas Cloud Accounting (9 item)
            for ($i = 1; $i <= 9; $i++) $table->integer("h_$i");

            // Section I: Kesimpulan Persepsi Responden (5 item)
            for ($i = 1; $i <= 5; $i++) $table->integer("i_$i");

            // Section J: Pertanyaan Penutup (3 fields)
            $table->string('penutup_metode');
            $table->string('penutup_kendala');
            $table->string('penutup_dukungan');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kuesioners');
    }
};
