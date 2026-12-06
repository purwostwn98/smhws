<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Mental Health Check kini wajib login mahasiswa: hasil disambungkan ke akun.
 * Baris lama (sebelum perubahan ini) tetap anonim dengan user_id NULL.
 */
class AddUserIdToSkrining extends Migration
{
    private const TABEL = ['skrining_publik', 'skrining_internet'];

    public function up(): void
    {
        foreach (self::TABEL as $tabel) {
            $this->forge->addColumn($tabel, [
                'user_id' => [
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => true,
                    'after'      => 'id',
                ],
            ]);
            $this->db->query("ALTER TABLE `{$tabel}` ADD INDEX `{$tabel}_user_id` (`user_id`)");
        }
    }

    public function down(): void
    {
        foreach (self::TABEL as $tabel) {
            $this->db->query("ALTER TABLE `{$tabel}` DROP INDEX `{$tabel}_user_id`");
            $this->forge->dropColumn($tabel, 'user_id');
        }
    }
}
