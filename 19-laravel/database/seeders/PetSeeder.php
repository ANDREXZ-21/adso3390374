<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PetSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $pet = new \App\Models\Pet;
    $pet->name = 'pocho';
    $pet->kind = 'dog';
    $pet->weigth = 10.4;
    $pet->age = 1;
    $pet->bread = 'crestado chino';
    $pet->location = 'manizales';
    $pet->description = 'Dogpool es una variante canina de Deadpool proveniente de un universo alternativo de Marvel Comics';
    $pet->save();


     $pet = new \App\Models\Pet;
$pet->name = 'manolo';
$pet->kind = 'dog';
$pet->weigth = 10.9;
$pet->age = 2;
$pet->bread = 'boxer';
$pet->location = 'pacora';
$pet->description = 'esta calvito pero da mucho amor';
$pet->save();


    $pet = new \App\Models\Pet;
$pet->name = 'caballosca';
$pet->kind = 'mitad caballo mitad mosca';
$pet->weigth = 12.3;
$pet->age = 3;
$pet->bread = 'cruce de caballo y abeja venezolana';
$pet->location = 'pacora';
$pet->description = 'caballo y mosca buena compañia';
$pet->save();
    }
}
