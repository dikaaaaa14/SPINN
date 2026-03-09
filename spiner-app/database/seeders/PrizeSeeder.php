<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PrizeSeeder extends Seeder
{
    public function run(): void
    {
        $prizes = [
            ['id'=>1, 'name'=>'Lighter',  'probability'=>5,  'stock'=>10,  'win_count'=>0, 'color'=>'#e74c3c', 'image'=>null],
            ['id'=>2, 'name'=>'T-Shirt',  'probability'=>15, 'stock'=>30,  'win_count'=>0, 'color'=>'#27ae60', 'image'=>null],
            ['id'=>3, 'name'=>'Sling Bag','probability'=>30, 'stock'=>100, 'win_count'=>0, 'color'=>'#f39c12', 'image'=>null],
            ['id'=>4, 'name'=>'Zonk',     'probability'=>40, 'stock'=>999, 'win_count'=>0, 'color'=>'#7f8c8d', 'image'=>null],
        ];

        foreach ($prizes as $prize) {
            \App\Models\Prize::create($prize);
        }
    }
}