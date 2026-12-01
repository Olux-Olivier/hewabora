
@extends('dashboard.layout')

@section('title', 'Gestion des Foods | HewaBora')

@section('page-heading', 'Gestion des Foods Lounge')

@push('styles')
<style>
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .page-section {
        animation: slideUp .5s ease-out both;
    }

    .category-tab,
    .action-button,
    .main-button {
        transition: all .2s ease;
    }

    .category-tab:hover {
        transform: translateY(-2px);
    }

    .action-button:hover {
        transform: scale(1.08);
    }

    .main-button:hover {
        transform: translateY(-2px) scale(1.02);
        box-shadow: 0 7px 16px rgba(217, 119, 6, .18);
    }

    .product-row {
        transition: background-color .2s ease;
    }

    .product-row:hover {
        background-color: #fffbeb;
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

<div class="space-y-6">

    <!-- EN-TÊTE -->
    <div class="page-section flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Foods Lounge
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Gestion des plats du Lounge Bar
            </p>
        </div>

        <a href="{{ url('/form') }}"
           class="main-button inline-flex items-center justify-center gap-2
                  px-5 py-3 rounded-xl bg-amber-500 hover:bg-amber-600
                  text-white text-sm font-semibold shadow-sm">

            <i class="fa-solid fa-plus"></i>
            Ajouter un plat

        </a>

    </div>


    <!-- TABLEAU DES NOURRITURES -->
    <section class="page-section bg-white border border-slate-200
                    rounded-2xl overflow-hidden shadow-sm">

        <!-- Barre supérieure -->
        <div class="h-1 bg-gradient-to-r from-amber-400 via-amber-500 to-yellow-300"></div>

        <!-- En-tête du tableau -->
        <div class="px-5 py-5">

            <div class="flex items-center justify-between gap-3">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600
                                flex items-center justify-center">
                        <i class="fa-solid fa-list text-lg"></i>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">
                            Liste des plats
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Foods Lounge
                        </p>
                    </div>

                </div>

                <span class="text-xs font-semibold text-amber-700
                             bg-amber-50 px-3 py-2 rounded-lg whitespace-nowrap">
                    {{ $foodProducts->count() }} résultat(s)
                </span>

            </div>

        </div>


        <!-- CATÉGORIES -->
        <div class="px-5 pb-5">

            <div class="flex flex-wrap gap-2">

                <!-- Tous les plats -->
                <a href="{{ request()->url() }}"
                   class="category-tab inline-flex items-center gap-2 px-3 py-2
                          rounded-lg text-xs font-semibold
                          {{ !$selectedType
                              ? 'bg-amber-500 text-white shadow-sm'
                              : 'bg-slate-100 text-slate-600 hover:bg-amber-50 hover:text-amber-700' }}">

                    Tous

                    <span class="{{ !$selectedType ? 'text-amber-100' : 'text-slate-400' }}">
                        {{ $totalFoods }}
                    </span>

                </a>

                <!-- Catégories dynamiques -->
                @foreach($dishTypes as $type)

                    <a href="{{ request()->url() }}?dish_type={{ urlencode($type) }}"
                       class="category-tab inline-flex items-center px-3 py-2
                              rounded-lg text-xs font-semibold
                              {{ $selectedType === $type
                                  ? 'bg-amber-500 text-white shadow-sm'
                                  : 'bg-slate-100 text-slate-600 hover:bg-amber-50 hover:text-amber-700' }}">

                        {{ $type }}

                    </a>

                @endforeach

            </div>

        </div>


        <!-- TABLEAU -->
        <div class="border-t border-slate-100 overflow-x-auto">

            <table class="w-full text-sm">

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

                    @forelse($foodProducts as $product)

                        <tr class="product-row">

                            <!-- Nom -->
                            <td class="px-5 py-4">

                                <p class="font-semibold text-slate-800">
                                    {{ $product->name }}
                                </p>

                                <p class="text-xs text-slate-400 mt-1">
                                    #{{ $product->id }}
                                </p>

                            </td>


                            <!-- Catégorie -->
                            <td class="px-5 py-4">

                                @if($product->dish_type)

                                    <span class="inline-flex px-3 py-1 rounded-lg
                                                 bg-amber-50 text-amber-700
                                                 text-xs font-medium">
                                        {{ $product->dish_type }}
                                    </span>

                                @else

                                    <span class="text-slate-400 italic text-xs">
                                        Non catégorisé
                                    </span>

                                @endif

                            </td>


                            <!-- Prix -->
                            <td class="px-5 py-4 text-right whitespace-nowrap">

                                <span class="font-bold text-slate-800">
                                    {{ number_format($product->price, 0, ',', ' ') }}
                                </span>

                                <span class="text-slate-500 text-xs">
                                    FC
                                </span>

                            </td>


                            <!-- Actions -->
                            <td class="px-5 py-4">

                                <div class="flex items-center justify-center gap-2">

                                    <!-- Modifier -->
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="action-button w-9 h-9 inline-flex items-center
                                              justify-center rounded-lg bg-blue-50
                                              text-blue-600 hover:bg-blue-100"
                                       title="Modifier">

                                        <i class="fa-solid fa-pen-to-square"></i>

                                    </a>


                                    <!-- Supprimer -->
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

                                            <i class="fa-solid fa-trash"></i>

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-5 py-16 text-center">

                                <div class="w-10 h-10 mx-auto mb-3 rounded-xl
                                            bg-amber-50 text-amber-500
                                            flex items-center justify-center">

                                    <i class="fa-solid fa-utensils text-lg"></i>

                                </div>

                                <p class="text-slate-400 font-medium">
                                    Aucun article trouvé.
                                </p>

                                @if($selectedType)

                                    <a href="{{ request()->url() }}"
                                       class="inline-block mt-3 text-sm text-amber-600
                                              hover:text-amber-700 font-semibold">

                                        Voir tous les plats

                                    </a>

                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

@endsection
