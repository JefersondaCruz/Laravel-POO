<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            'name'=> 'iphone 7 plus',
            'price'=> 2000.00,
            'description' => 'celular de cabra macho',
        ]);

        DB::table('products')->insert([
            'name'=> 'mochila flighs',
            'price'=> 10.00,
            'description' => 'mochila de homem',
        ]);

        DB::table('products')->insert([
            'name'=> 'camiseta rockseat',
            'price'=> 27.00,
            'description' => 'camiseta do foguete',
        ]);
    }
}
