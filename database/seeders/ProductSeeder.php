<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('products')->insert([
            
           [
            'name'=>'OPPO mobile',
            "price"=>"20000",
            "description"=>" a smartphone with 4gb ram and much more feature",
            "category"=>"5g mobile",
            "gallery"=>"https://doiqgxrhp4iii.cloudfront.net/A55%206128GB%20S%20BLACK_1_11zon.jpg"
            
           ],
           
            [
            'name'=>'SAMSUNG TV',
            "price"=>"10000",
            "description"=>" a smart TV with 4k video and much more feature",
            "category"=>"TV",
            "gallery"=>"https://images.indianexpress.com/2021/03/samsungtvplus.jpg"
            
            ],
            [
            'name'=>'BYCYLE',
            "price"=>"10000",
            "description"=>" a bycycle with and much more feature",
            "category"=>"bycycle",
            "gallery"=>"https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSVSR3WB0Y71PXQ9vQ_7mV3HZhbCpC_F2gzSA&s"
            ],
            [
            'name'=>'sony tv',
            "price"=>"10000",
            "description"=>" a tv and much more feature",
            "category"=>"sony tv",
            "gallery"=>"https://5.imimg.com/data5/NZ/DD/YQ/SELLER-65613283/sony-bravia-non-smart-led-tv.jpg"
            ]

           
                
            
                



         ]);

    }
}
