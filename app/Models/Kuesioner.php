<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kuesioner extends Model
{
    protected $table = 'kuesioners';

    protected $fillable = [
        'user_id',
        'jenis_kelamin',
        'semester',
        'mahasiswa_akuntansi',
        'pernah_belajar_manual',
        'pernah_pakai_cloud',
        'aplikasi_cloud_used',
        'frekuensi_cloud',
        
        // Section C (8 items)
        'c_1', 'c_2', 'c_3', 'c_4', 'c_5', 'c_6', 'c_7', 'c_8',
        // Section D (8 items)
        'd_1', 'd_2', 'd_3', 'd_4', 'd_5', 'd_6', 'd_7', 'd_8',
        // Section E (8 items)
        'e_1', 'e_2', 'e_3', 'e_4', 'e_5', 'e_6', 'e_7', 'e_8',
        // Section F (9 items)
        'f_1', 'f_2', 'f_3', 'f_4', 'f_5', 'f_6', 'f_7', 'f_8', 'f_9',
        // Section G (8 items)
        'g_1', 'g_2', 'g_3', 'g_4', 'g_5', 'g_6', 'g_7', 'g_8',
        // Section H (9 items)
        'h_1', 'h_2', 'h_3', 'h_4', 'h_5', 'h_6', 'h_7', 'h_8', 'h_9',
        // Section I (5 items)
        'i_1', 'i_2', 'i_3', 'i_4', 'i_5',

        // Section J (3 items)
        'penutup_metode',
        'penutup_kendala',
        'penutup_dukungan',
    ];

    protected $casts = [
        'aplikasi_cloud_used' => 'array',
    ];

    protected $appends = ['score'];

    public function getScoreAttribute()
    {
        $total = 0;
        // C (8 items)
        for ($i = 1; $i <= 8; $i++) $total += $this->{"c_$i"} ?? 0;
        // D (8 items)
        for ($i = 1; $i <= 8; $i++) $total += $this->{"d_$i"} ?? 0;
        // E (8 items)
        for ($i = 1; $i <= 8; $i++) $total += $this->{"e_$i"} ?? 0;
        // F (9 items)
        for ($i = 1; $i <= 9; $i++) $total += $this->{"f_$i"} ?? 0;
        // G (8 items)
        for ($i = 1; $i <= 8; $i++) $total += $this->{"g_$i"} ?? 0;
        // H (9 items)
        for ($i = 1; $i <= 9; $i++) $total += $this->{"h_$i"} ?? 0;
        // I (5 items)
        for ($i = 1; $i <= 5; $i++) $total += $this->{"i_$i"} ?? 0;
        return $total;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
