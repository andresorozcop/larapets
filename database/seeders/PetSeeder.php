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
        $pet->name = 'Max';
        $pet->kind = 'dog';
        $pet->weight = 28;
        $pet->age = 4;
        $pet->breed = 'Labrador Retriever';
        $pet->location = 'Bogotá Cundinamarca';
        $pet->description = 'A playful and obedient dog who loves long walks around Parque Simón Bolívar.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Sasha';
        $pet->kind = 'cat';
        $pet->weight = 6;
        $pet->age = 5;
        $pet->breed = 'Maine Coon';
        $pet->location = 'Medellín Antioquia';
        $pet->description = 'A majestic large cat with a fluffy tail, very gentle and fond of cuddles.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Paco';
        $pet->kind = 'parrot';
        $pet->weight = 0.4;
        $pet->age = 9;
        $pet->breed = 'Yellow-headed Amazon';
        $pet->location = 'Cali Valle del Cauca';
        $pet->description = 'A talkative parrot who whistles salsa tunes and greets every visitor.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Toby';
        $pet->kind = 'dog';
        $pet->weight = 11;
        $pet->age = 2;
        $pet->breed = 'French Bulldog';
        $pet->location = 'Bucaramanga Santander';
        $pet->description = 'A small but charismatic dog, snores loudly and adores naps in the sun.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Mishi';
        $pet->kind = 'cat';
        $pet->weight = 5;
        $pet->age = 2;
        $pet->breed = 'Bengal';
        $pet->location = 'Tunja Boyacá';
        $pet->description = 'A wild-patterned cat with boundless energy and a love for climbing shelves.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Lucero';
        $pet->kind = 'horse';
        $pet->weight = 380;
        $pet->age = 6;
        $pet->breed = 'Paso Fino Colombiano';
        $pet->location = 'Ibagué Tolima';
        $pet->description = 'An elegant horse with the smooth four-beat gait typical of the breed, perfect for trail rides.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Trompita';
        $pet->kind = 'hamster';
        $pet->weight = 0.03;
        $pet->age = 1;
        $pet->breed = 'Roborovski';
        $pet->location = 'Floridablanca Santander';
        $pet->description = 'Tiny and incredibly fast, spends the night running on the wheel and digging tunnels.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Concha';
        $pet->kind = 'turtle';
        $pet->weight = 4;
        $pet->age = 12;
        $pet->breed = 'Morrocoy';
        $pet->location = 'Neiva Huila';
        $pet->description = 'A peaceful land turtle who enjoys basking on warm rocks and munching tropical fruit.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Gigi';
        $pet->kind = 'rabbit';
        $pet->weight = 1.8;
        $pet->age = 2;
        $pet->breed = 'Mini Rex';
        $pet->location = 'Popayán Cauca';
        $pet->description = 'A velvet-coated rabbit who loves leafy greens and gentle petting sessions.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Coco';
        $pet->kind = 'guinea pig';
        $pet->weight = 1;
        $pet->age = 2;
        $pet->breed = 'Abyssinian';
        $pet->location = 'Pasto Nariño';
        $pet->description = 'A friendly rosette-coated guinea pig who whistles loudly whenever food appears.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Dorado';
        $pet->kind = 'fish';
        $pet->weight = 0.1;
        $pet->age = 2;
        $pet->breed = 'Goldfish';
        $pet->location = 'Armenia Quindío';
        $pet->description = 'A bright golden fish swimming gracefully through a tank decorated with river stones.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Rocco';
        $pet->kind = 'dog';
        $pet->weight = 45;
        $pet->age = 5;
        $pet->breed = 'Rottweiler';
        $pet->location = 'Cúcuta Norte de Santander';
        $pet->description = 'Strong and protective on guard, but a complete softie around his family.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Pelusa';
        $pet->kind = 'cat';
        $pet->weight = 5;
        $pet->age = 4;
        $pet->breed = 'British Shorthair';
        $pet->location = 'Sogamoso Boyacá';
        $pet->description = 'A plush teddy-bear cat with copper eyes and a wonderfully calm personality.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Iggy';
        $pet->kind = 'iguana';
        $pet->weight = 3;
        $pet->age = 6;
        $pet->breed = 'Green Iguana';
        $pet->location = 'Girardot Cundinamarca';
        $pet->description = 'A sun-loving reptile that climbs branches and enjoys a daily diet of fresh greens.';
        $pet->save();

        $pet = new Pet;
        $pet->name = 'Pluma';
        $pet->kind = 'bird';
        $pet->weight = 0.1;
        $pet->age = 3;
        $pet->breed = 'Cockatiel';
        $pet->location = 'Envigado Antioquia';
        $pet->description = 'A cheerful bird with bright orange cheeks who loves to whistle melodies all day.';
        $pet->save();
    }
}
