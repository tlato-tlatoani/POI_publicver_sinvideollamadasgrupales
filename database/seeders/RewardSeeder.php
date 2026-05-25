<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reward;

class RewardSeeder extends Seeder
{
    
    public function run(): void
    {
      //1
        Reward::create([
            'name'        => 'Insignia Alebrije',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Alebrije.jpg',
        ]);
        
     //2   
        Reward::create([
            'name'        => 'Insignia Cactus',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Cactus.jpg',
        ]);

    //3
        Reward::create([
            'name'        => 'Insignia Calavera',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Calavera.jpg',
        ]);

    //3    
        Reward::create([
            'name'        => 'Insignia Cempasuchil',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Cempasuchil.jpg',
        ]);

    //4    
        Reward::create([
            'name'        => 'Insignia Concha',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Concha.jpg',
        ]);

    //5

        Reward::create([
            'name'        => 'Insignia Flor',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Flor.jpg',
        ]);

    //6
         Reward::create([
            'name'        => 'Insignia Guitarra',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Guitarra.jpg',
        ]);

    //7
        Reward::create([
            'name'        => 'Insignia Mariachi',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Mariachi.jpg',
        ]);

    //8
        Reward::create([
            'name'        => 'Insignia Muñeca',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Muñeca.jpg',
        ]);

    //9    
        Reward::create([
            'name'        => 'Insignia Papel',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Papel.jpg',
        ]);

    //10    
        Reward::create([
            'name'        => 'Insignia Pozole',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Pozole.jpg',
        ]);

     //11    
        Reward::create([
            'name'        => 'Insignia Salsa',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Salsa.jpg',
        ]);

    //12    
        Reward::create([
            'name'        => 'Insignia Tacos',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Tacos.jpg',
        ]);

    //13    
        Reward::create([
            'name'        => 'Insignia Vela',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Vela.jpg',
        ]);

    //14    
        Reward::create([
            'name'        => 'Insignia Sombrero',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Sombrero.jpg',
        ]);

    //15    
        Reward::create([
            'name'        => 'Insignia Elote',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Elote.jpg',
        ]);

     //16    
        Reward::create([
            'name'        => 'Insignia Pinata',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Pinata.jpg',
        ]);

    //17  
        Reward::create([
            'name'        => 'Insignia Mariposa',
            'type'        => 'badge',
            'cost_points' => 5,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\Mariposa.jpg',
        ]);

    //descuentos

         Reward::create([
            'name'        => '30% de Descuento',
            'type'        => 'discount',
            'cost_points' => 50,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\destinariologo1.png',
        ]);

          Reward::create([
            'name'        => '50% de Descuento',
            'type'        => 'discount',
            'cost_points' => 150,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\destinariologo1.png',
        ]);

        Reward::create([
            'name'        => '75% de Descuento',
            'type'        => 'discount',
            'cost_points' => 200,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\destinariologo1.png',
        ]);

        Reward::create([
            'name'        => '100% de Descuento',
            'type'        => 'discount',
            'cost_points' => 500,
            'is_active'   => true,
            'image'       => 'public\storage\rewards\destinariologo1.png',
        ]);

        

    //1
    //2
    //3
    //4
    }

}
