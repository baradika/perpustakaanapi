<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PenerbitSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('penerbits')->insert([
            [
                'kodePenerbit' => 'PNB001',
                'penerbit' => 'Gramedia',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kodePenerbit' => 'PNB002',
                'penerbit' => 'Erlangga',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kodePenerbit' => 'PNB003',
                'penerbit' => 'Mizan',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kodePenerbit' => 'PNB004',
                'penerbit' => 'Andi Publisher',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kodePenerbit' => 'PNB005',
                'penerbit' => 'Bentang Pustaka',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'kodePenerbit' => 'PNB006',
                'penerbit' => 'Deepublish',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ]);
    }
}
