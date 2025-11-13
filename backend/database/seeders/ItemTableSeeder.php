<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ItemTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('items')->insert([
            // lengthは意味を持たない列とする
            ['name' => '高そうなツボ', 'maker' => '任天堂', 'material' => '土器', 'capacity' => 1500, 'length' => 0, 'width' => 32, 'height' => 40, 'weight' => 2.4, 'price' => 40000, 'genre' => '有田焼', 'image' => 'ex-jar-01.jpg', 'tag' => '任天堂,有田焼,土器,美品,とても高価'],
            ['name' => 'ジローの壺', 'maker' => '半角斎', 'material' => '陶器', 'capacity' => 1000, 'length' => 0, 'width' => 32, 'height' => 56, 'weight' => 5, 'price' => 28900, 'genre' => '美濃焼', 'image' => 'ex-jar-02.jpg', 'tag' => '半角斎,美濃焼,陶器,そこそこ美品,高価'],
            ['name' => 'サブロー', 'maker' => '美容室S', 'material' => '磁器', 'capacity' => 900, 'length' => 0, 'width' => 35, 'height' => 32, 'weight' => 2, 'price' => 17800, 'genre' => '有田焼', 'image' => 'ex-jar-03.jpg', 'tag' => 'サブロー,有田焼,磁器,そこそこ美品,そこそこ高価'],
            ['name' => 'フォースとともに', 'maker' => 'マスター', 'material' => '陶器', 'capacity' => 800, 'length' => 0, 'width' => 32, 'height' => 40, 'weight' => 1.4, 'price' => 2980, 'genre' => '砥部焼', 'image' => 'ex-jar-04.jpg', 'tag' => 'マスター,砥部焼,陶器,美品,お手頃価格'],
            ['name' => 'G5', 'maker' => 'シュノーズ', 'material' => 'せっ器', 'capacity' => 1400, 'length' => 0, 'width' => 30, 'height' => 48, 'weight' => 6, 'price' => 36500, 'genre' => '信楽焼', 'image' => 'ex-jar-05.jpg', 'tag' => 'シュノーズ,信楽焼,せっ器,美品,とても高価'],
            ['name' => '食欲の秋', 'maker' => 'シックス', 'material' => '陶器', 'capacity' => 820, 'length' => 0, 'width' => 24, 'height' => 40, 'weight' => 1.5, 'price' => 24600, 'genre' => '備前焼', 'image' => 'ex-jar-06.jpg', 'tag' => 'シックス,備前焼,陶器,そこそこ美品,高価'],
        ]);
        
    }
}
