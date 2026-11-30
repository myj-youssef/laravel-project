<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catalogue par catégorie</title>
    <link rel="stylesheet" href="{{ asset('catalogue.css') }}">
</head>
<body>
    <main class="catalogue">
        <header class="catalogue-header">
            <h1>Catalogue par catégorie</h1>
        </header>

        @if ($categories->isEmpty())
            <p class="empty">Aucune catégorie disponible.</p>
        @endif

        <div class="categories">
            @foreach ($categories as $categorie)
                <section class="category" aria-labelledby="categorie-{{ $categorie->id }}">
                    <header class="category-header">
                        <h2 id="categorie-{{ $categorie->id }}">{{ $categorie->nom }}</h2>
                        @if ($categorie->description)
                            <p>{{ $categorie->description }}</p>
                        @endif
                    </header>

                    @if ($categorie->produits->isEmpty())
                        <p class="empty">Aucun produit dans cette catégorie.</p>
                    @else
                        <ul class="products" role="list">
                            @foreach ($categorie->produits as $produit)
                                <li class="product">
                                    <span>{{ $produit->nom }}</span>
                                    <span class="price">{{ number_format((float) $produit->prix, 2, ',', ' ') }}&nbsp;DH</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endforeach
        </div>
    </main>
</body>
</html>
