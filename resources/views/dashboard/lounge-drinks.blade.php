
@extends('dashboard.layout')

@section('title', 'Gestion des Drinks | HewaBora')

@section('page-heading', 'Gestion des Drinks Lounge')

@push('styles')
<style>
    /* Apparition progressive des éléments */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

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

    .animate-fade {
        animation: fadeIn .6s ease both;
    }

    .animate-up {
        opacity: 0;
        animation: slideUp .65s cubic-bezier(.22, 1, .36, 1) both;
    }

    .delay-1 { animation-delay: .1s; }
    .delay-2 { animation-delay: .2s; }
    .delay-3 { animation-delay: .3s; }

    /* Cartes statistiques */
    .stat-card {
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(15, 23, 42, .07);
    }

    /* Onglets */
    .category-tab {
        transition: transform .2s ease, background-color .2s ease,
                    color .2s ease, box-shadow .2s ease;
    }

    .category-tab:hover {
        transform: translateY(-2px);
    }

    /* Lignes du tableau */
    .product-row {
        transition: background-color .2s ease;
    }

    .product-row:hover {
        background-color: #f8fafc;
    }

    /* Boutons d'action */
    .action-button {
        transition: transform .2s ease, background-color .2s ease;
    }

    .action-button:hover {
        transform: scale(1.08);
    }

    .action-button:active {
        transform: scale(.96);
    }

    /* Bouton principal */
    .main-button {
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .main-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 15px rgba(217, 154, 24, .18);
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }

        .animate-up {
            opacity: 1;
        }
    }
</style>
@endpush

@section('content')

<div class="space-y-7">

    <!-- INTRODUCTION ET ACTION -->
    <div class="animate-fade flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fa-solid fa-martini-glass text-xl"></i>
                </div>

                <div>
                    <h1 class="text-xl font-bold text-slate-900">
                        Gestion des boissons
                    </h1>

                    <p class="text-sm text-slate-500 mt-1">
                        Gérez les boissons disponibles dans l'espace Lounge.
                    </p>
                </div>
            </div>
        </div>

        <a href="{{ url('/form') }}"
           class="main-button inline-flex items-center justify-center px-5 py-3 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold shadow-sm">

            <i class="fa-solid fa-plus mr-2"></i>
            Ajouter une boisson
        </a>

    </div>

    <!-- STATISTIQUES -->
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

        <!-- Total boissons -->
        <div class="stat-card animate-up delay-1 bg-white border border-slate-200 rounded-xl p-5">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">
                        Total des boissons
                    </p>

                    <h2 class="text-3xl font-bold text-slate-900 mt-2">
                        {{ $totalDrinks }}
                    </h2>

                    <p class="text-xs text-slate-400 mt-1">
                        Boissons enregistrées
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <i class="fa-solid fa-glass-water text-xl"></i>
                </div>
            </div>

        </div>

        <!-- Catégories -->
        <div class="stat-card animate-up delay-2 bg-white border border-slate-200 rounded-xl p-5">

            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500">
                        Catégories disponibles
                    </p>

                    <h2 class="text-3xl font-bold text-slate-900 mt-2">
                        {{ $dishTypes->count() }}
                    </h2>

                    <p class="text-xs text-slate-400 mt-1">
                        Types de boissons
                    </p>
                </div>

                <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i class="fa-solid fa-layer-group text-xl"></i>
                </div>
            </div>

        </div>

    </div>

    <!-- LISTE DES BOISSONS -->
    <section class="animate-up delay-3 bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">

        <!-- En-tête -->
        <div class="p-5 border-b border-slate-200">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Liste des boissons
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Sélectionnez une catégorie pour filtrer les boissons.
                    </p>
                </div>

                <span class="text-xs font-medium text-slate-500 bg-slate-100 px-3 py-2 rounded-lg">
                    <i class="fa-solid fa-list mr-1"></i>
                    {{ $drinkProducts->count() }} résultat(s)
                </span>

            </div>

        </div>

        <!-- ONGLET DES CATÉGORIES -->
        <div class="px-5 py-4 border-b border-slate-200">

            <div class="flex flex-wrap gap-2">

                <!-- Toutes les boissons -->
                <a href="{{ request()->url() }}"
                   class="category-tab inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium
                   {{ !$selectedType
                        ? 'bg-amber-500 text-white shadow-sm'
                        : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">

                    <i class="fa-solid fa-border-all mr-2"></i>
                    Toutes

                    <span class="ml-2 {{ !$selectedType ? 'text-amber-100' : 'text-slate-400' }}">
                        {{ $totalDrinks }}
                    </span>

                </a>

                <!-- Catégories dynamiques -->
                @foreach($dishTypes as $type)

                    <a href="{{ request()->url() }}?dish_type={{ urlencode($type) }}"
                       class="category-tab inline-flex items-center px-4 py-2 rounded-lg text-sm font-medium
                       {{ $selectedType === $type
                            ? 'bg-amber-500 text-white shadow-sm'
                            : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">

                        <i class="fa-solid fa-tag mr-2"></i>
                        {{ $type }}

                    </a>

                @endforeach

            </div>

        </div>

        <!-- INFORMATIONS SUR LE FILTRE -->
        <div class="px-5 py-4 bg-slate-50 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

            <div class="text-sm text-slate-600">

                @if($selectedType)

                    <span class="text-slate-500">Catégorie sélectionnée :</span>

                    <span class="font-semibold text-amber-700 ml-1">
                        {{ $selectedType }}
                    </span>

                @else

                    <span class="font-semibold text-slate-800">
                        Toutes les catégories
                    </span>

                @endif

            </div>

            <div class="text-sm text-slate-500">
                {{ $drinkProducts->count() }} boisson(s)
            </div>

        </div>

        <!-- TABLEAU -->
        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-white text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="text-left px-5 py-4 font-semibold">
                            Boisson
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

                    @forelse($drinkProducts as $product)

                        <tr class="product-row">

                            <!-- Nom -->
                            <td class="px-5 py-4">

                                <div class="font-semibold text-slate-800">
                                    {{ $product->name }}
                                </div>

                                <div class="text-xs text-slate-400 mt-1">
                                    Référence : #{{ $product->id }}
                                </div>

                            </td>

                            <!-- Catégorie -->
                            <td class="px-5 py-4">

                                @if($product->dish_type)

                                    <span class="inline-flex items-center px-3 py-1 rounded-md bg-amber-50 text-amber-700 text-xs font-medium">
                                        {{ $product->dish_type }}
                                    </span>

                                @else

                                    <span class="text-slate-400 italic">
                                        Non catégorisé
                                    </span>

                                @endif

                            </td>

                            <!-- Prix -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">

                                <span class="font-semibold text-slate-900">
                                    {{ number_format($product->price, 0, ',', ' ') }}
                                </span>

                                <span class="text-slate-500">
                                    FC
                                </span>

                            </td>

                            <!-- Actions -->
                            <td class="px-5 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    <!-- Modifier -->
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="action-button inline-flex items-center justify-center w-9 h-9 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100"
                                       title="Modifier">

                                        <i class="fa-solid fa-pen-to-square"></i>

                                    </a>

                                    <!-- Supprimer -->
                                    <form action="{{ route('products.destroy', $product->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Voulez-vous vraiment supprimer cette boisson ?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-button inline-flex items-center justify-center w-9 h-9 rounded-lg bg-red-50 text-red-600 hover:bg-red-100"
                                                title="Supprimer">

                                            <i class="fa-solid fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-5 py-14 text-center">

                                <div class="w-14 h-14 mx-auto rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                    <i class="fa-solid fa-glass-water text-2xl"></i>
                                </div>

                                <p class="font-semibold text-slate-700">
                                    Aucune boisson trouvée
                                </p>

                                <p class="text-sm text-slate-400 mt-1">
                                    Cette catégorie ne contient aucune boisson.
                                </p>

                                @if($selectedType)

                                    <a href="{{ request()->url() }}"
                                       class="inline-block mt-4 text-amber-600 hover:text-amber-700 font-medium">

                                        Voir toutes les boissons

                                    </a>

                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PIED DU TABLEAU -->
        <div class="px-5 py-4 border-t border-slate-200 bg-slate-50">

            <p class="text-xs text-slate-500">
                <i class="fa-solid fa-circle-info mr-1"></i>
                Les catégories sont automatiquement récupérées depuis le champ dish_type.
            </p>

        </div>

    </section>

</div>

@endsection
