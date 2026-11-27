<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pet;

class PetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pet = new Pet;
        $pet ->name         = "Alaska";
        $pet ->kind         = "Dog";
        $pet ->weight       = 9.1;
        $pet ->age          = 7;
        $pet ->breed        = "German Sheperd";
        $pet ->location     = "Manizales";
        $pet ->description  = "Very playfull and lovely";
        $pet ->save();

        $pet = new Pet;
        $pet ->name         = "Luna";
        $pet ->kind         = "Cat";
        $pet ->weight       = 4.5;
        $pet ->age          = 1;
        $pet ->breed        = "Ragdoll";
        $pet ->location     = "Pitalito";
        $pet ->description  = "Quiet and lovely, has blue eyes";
        $pet ->save();

        $pet = new Pet;
        $pet ->name         = "Peppa";
        $pet ->kind         = "Pig";
        $pet ->weight       = 10;
        $pet ->age          = 2;
        $pet ->breed        = "Mini Pig";
        $pet ->location     = "Jamundí";
        $pet ->description  = "Very playfull and loves to make a mess";
        $pet ->save();
    }
}
