<?php

namespace Tests\Feature;

use App\Models\Categorie;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_le_catalogue_presente_les_produits_par_categorie_en_deux_requetes(): void
    {
        $this->seed();
        $this->expectsDatabaseQueryCount(2);

        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder([
                'Électronique',
                'Ordinateur Portable Pro 15"',
                '9 500,00',
                'Smartphone Galaxy X',
                'Casque Bluetooth Sans Fil',
                'Vêtements',
                'Veste en Jean Classique',
                'T-shirt Coton Bio',
                'Maison & Cuisine',
                'Machine à Café Expresso',
            ])
            ->assertViewHas('categories', function ($categories): bool {
                return $categories->every->relationLoaded('produits')
                    && $categories->pluck('produits')->map->count()->all() === [3, 2, 1];
            });
    }

    public function test_le_catalogue_affiche_un_message_sans_categorie(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeText('Aucune catégorie disponible.');
    }

    public function test_une_categorie_sans_produit_reste_visible(): void
    {
        Categorie::create(['nom' => 'Papeterie']);

        $this->get('/')
            ->assertOk()
            ->assertSeeTextInOrder(['Papeterie', 'Aucun produit dans cette catégorie.']);
    }

    public function test_un_produit_appartient_a_sa_categorie_et_est_supprime_avec_elle(): void
    {
        $categorie = Categorie::create(['nom' => 'Papeterie']);
        $produit = $categorie->produits()->create(['nom' => 'Cahier', 'prix' => '12.50']);

        $this->assertTrue($produit->categorie->is($categorie));
        $this->assertSame('12.50', $produit->prix);

        $categorie->delete();

        $this->assertModelMissing($produit);
    }
}
