<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AsetSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'kode_aset'  => 'AST-001',
                'nama_aset'  => 'Laptop Dell Latitude',
                'lokasi'     => 'Staff Administrasi',
                'kondisi'    => 'Baik',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'kode_aset'  => 'AST-002',
                'nama_aset'  => 'Printer Epson L3110',
                'lokasi'     => 'Staff Administrasi',
                'kondisi'    => 'Rusak',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'kode_aset'  => 'AST-003',
                'nama_aset'  => 'Monitor LG 24 Inch',
                'lokasi'     => 'IT Room',
                'kondisi'    => 'Baik',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'kode_aset'  => 'AST-004',
                'nama_aset'  => 'Switch Cisco 24 Port',
                'lokasi'     => 'IT Room',
                'kondisi'    => 'Baik',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'kode_aset'  => 'AST-005',
                'nama_aset'  => 'Router Cisco',
                'lokasi'     => 'IT Room',
                'kondisi'    => 'Baik',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'kode_aset'  => 'AST-006',
                'nama_aset'  => 'Access Point TP-Link',
                'lokasi'     => 'Ruang Rawat Inap Lantai 2',
                'kondisi'    => 'Rusak',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];
        $this->db->table('aset')->insertBatch($data);
    }
}
