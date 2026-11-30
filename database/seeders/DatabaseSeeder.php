<?php

namespace Database\Seeders;

use App\Models\Categorie;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $catalogue = [
            [
                'nom' => 'Électronique',
                'description' => 'Ordinateurs, smartphones et accessoires high-tech',
                'produits' => [
                    ['nom' => 'Ordinateur Portable Pro 15"', 'prix' => '9500.00', 'stock' => 12],
                    ['nom' => 'Smartphone Galaxy X', 'prix' => '4200.00', 'stock' => 25],
                    ['nom' => 'Casque Bluetooth Sans Fil', 'prix' => '450.00', 'stock' => 40],
                ],
            ],
            [
                'nom' => 'Vêtements',
                'description' => 'Mode homme, femme et enfant',
                'produits' => [
                    ['nom' => 'Veste en Jean Classique', 'prix' => '350.00', 'stock' => 18],
                    ['nom' => 'T-shirt Coton Bio', 'prix' => '120.00', 'stock' => 50],
                ],
            ],
            [
                'nom' => 'Maison & Cuisine',
                'description' => 'Électroménager et décoration intérieure',
                'produits' => [
                    ['nom' => 'Machine à Café Expresso', 'prix' => '1200.00', 'stock' => 8],
                ],
            ],
        ];

        DB::transaction(function () use ($catalogue): void {
            foreach ($catalogue as $entree) {
                $categorie = Categorie::firstOrCreate(
                    ['nom' => $entree['nom']],
                    ['description' => $entree['description']],
                );

                foreach ($entree['produits'] as $produit) {
                    $categorie->produits()->firstOrCreate(
                        ['nom' => $produit['nom']],
                        ['prix' => $produit['prix'], 'stock' => $produit['stock']],
                    );
                }
            }
        });
    }
}
