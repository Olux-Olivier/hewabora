
@extends('dashboard.layout')

@section('title', 'Foods Night | Hewa Bora')

@section('page-heading', 'Foods Night')

@push('styles')
<style>
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .page-section {
        animation: slideUp .6s ease-out both;
    }

    .add-button,
    .action-button {
        transition: all .2s ease;
    }

    .add-button:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 20px rgba(22, 163, 74, .2);
    }

    .action-button:hover {
        transform: scale(1.08);
    }

    .action-button:active {
        transform: scale(.96);
    }

    .product-row {
        transition: background-color .2s ease;
    }

    .product-row:hover {
        background-color: #f0fdf4;
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>
@endpush

@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- EN-TÊTE -->
    <div class="page-section flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <div class="flex items-center gap-2 mb-2">

                <span class="w-9 h-9 flex items-center justify-center rounded-xl
                             bg-green-50 text-green-600">
                    <i class="fas fa-utensils"></i>
                </span>

                <p class="text-sm font-semibold text-green-600 uppercase tracking-wider">
                    Night Club
                </p>

            </div>

            <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">
                
            </h1>

            <p class="text-sm text-slate-500 mt-2">

            </p>
        </div>

        <!-- AJOUTER UN ARTICLE -->
        <a href="{{ url('/form') }}"
           class="add-button inline-flex items-center justify-center gap-2
                  bg-green-600 hover:bg-green-700 text-white
                  font-semibold px-5 py-3 rounded-xl shadow-sm">

            <i class="fas fa-plus"></i>
            Ajouter un article

        </a>

    </div>


    <!-- TABLEAU DES ARTICLES -->
    <section class="page-section bg-white border border-slate-200
                    rounded-2xl overflow-hidden shadow-sm">

        <!-- BANDE VERTE -->
        <div class="h-1 bg-gradient-to-r from-green-500 via-green-600 to-emerald-400"></div>


        <!-- EN-TÊTE DU TABLEAU -->
        <div class="px-5 py-5">

            <div class="flex items-center justify-between gap-3">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-green-50 text-green-600
                                flex items-center justify-center">
                        <i class="fas fa-list text-lg"></i>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">
                            Liste des plats
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Produits enregistrés dans Foods Night
                        </p>
                    </div>

                </div>

                <span class="text-xs font-semibold text-green-700
                             bg-green-50 px-3 py-2 rounded-lg whitespace-nowrap">
                    {{ $foodProducts->flatten(1)->count() }} produit(s)
                </span>

            </div>

        </div>


        <!-- CONTENU DU TABLEAU -->
        <div class="border-t border-slate-100 overflow-x-auto">

            <table class="w-full text-sm">

                <!-- COLONNES -->
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase">

                    <tr>
                        <th class="text-left px-5 py-4 font-semibold">
                            Article
                        </th>

                        <th class="text-left px-5 py-4 font-semibold">
                            Catégorie
                        </th>

                        <th class="text-right px-5 py-4 font-semibold">
                            Prix
                        </th>

                        <th class="text-center px-5 py-4 font-semibold">
                            Actions
                        </th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($foodProducts->flatten(1) as $product)

                        <tr class="product-row">

                            <!-- NOM ET ID -->
                            <td class="px-5 py-4">

                                <p class="font-semibold text-slate-800">
                                    {{ $product->name }}
                                </p>

                                <p class="text-xs text-slate-400 mt-1">
                                    ID : {{ $product->id }}
                                </p>

                            </td>


                            <!-- CATÉGORIE -->
                            <td class="px-5 py-4">

                                @if($product->dish_type)

                                    <span class="inline-flex items-center px-3 py-1
                                                 rounded-lg bg-green-50
                                                 text-green-700 text-xs font-medium">
                                        {{ $product->dish_type }}
                                    </span>

                                @else

                                    <span class="text-slate-400 italic text-xs">
                                        Non catégorisé
                                    </span>

                                @endif

                            </td>


                            <!-- PRIX -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">

                                <span class="font-bold text-slate-800">
                                    {{ number_format($product->price, 0, ',', ' ') }}
                                </span>

                                <span class="text-slate-500 text-xs">
                                    $
                                </span>

                            </td>


                            <!-- ACTIONS -->
                            <td class="px-5 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    <!-- MODIFIER -->
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="action-button w-9 h-9 inline-flex items-center
                                              justify-center rounded-lg bg-blue-50
                                              text-blue-600 hover:bg-blue-100"
                                       title="Modifier">

                                        <i class="fas fa-pen-to-square"></i>

                                    </a>


                                    <!-- SUPPRIMER -->
                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer cet article ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-button w-9 h-9 inline-flex items-center
                                                       justify-center rounded-lg bg-red-50
                                                       text-red-600 hover:bg-red-100"
                                                title="Supprimer">

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <!-- AUCUN PRODUIT -->
                        <tr>
                            <td colspan="4" class="px-5 py-16 text-center">

                                <div class="w-10 h-10 mx-auto mb-3 rounded-xl
                                            bg-green-50 text-green-500
                                            flex items-center justify-center">

                                    <i class="fas fa-utensils text-lg"></i>

                                </div>

                                <p class="text-slate-400 font-medium">
                                    Aucun article trouvé.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

@endsection
