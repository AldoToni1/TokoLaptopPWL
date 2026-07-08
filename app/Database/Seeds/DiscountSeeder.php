<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DiscountSeeder extends Seeder
{
    public function run()
    {
        $nominals = [100000, 200000, 150000, 250000, 300000, 175000, 225000, 125000, 275000, 350000];
        $now      = date('Y-m-d H:i:s');
        $start    = date('Y-m-d');

        for ($i = 0; $i < 10; $i++) {
            $this->db->table('discount')->insert([
                'tanggal'    => date('Y-m-d', strtotime($start . " +{$i} days")),
                'nominal'    => $nominals[$i],
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}
