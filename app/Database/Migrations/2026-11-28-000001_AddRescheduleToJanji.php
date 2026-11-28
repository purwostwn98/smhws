<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRescheduleToJanji extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('janji', [
            'jumlah_reschedule' => [
                'type'       => 'TINYINT',
                'constraint' => 3,
                'unsigned'   => true,
                'default'    => 0,
                'after'      => 'mahasiswa_konfirmasi_at',
            ],
            // Ringkasan jadwal sebelum reschedule terakhir, untuk ditampilkan ke admin & mahasiswa
            'jadwal_sebelumnya' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'jumlah_reschedule',
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('janji', ['jumlah_reschedule', 'jadwal_sebelumnya']);
    }
}
