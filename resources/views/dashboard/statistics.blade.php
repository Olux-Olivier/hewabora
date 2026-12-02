
@extends('dashboard.layout')

@section('title', 'Statistiques | Hewa Bora')

@section('page-heading', 'Statistiques')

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

    .stat-card {
        transition: transform .25s ease, box-shadow .25s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 25px rgba(0, 0, 0, .08);
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.08);
    }

    .stat-icon {
        transition: transform .25s ease;
    }

    .category-card {
        transition: background .2s ease, border-color .2s ease,
                    transform .2s ease;
    }

    .category-card:hover {
        background: #fffbeb;
        border-color: #facc15;
        transform: translateY(-2px);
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

<div class="max-w-7xl mx-auto space-y-8">

    {{-- INTRODUCTION : CONSERVÉE --}}
    <div class="page-section">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-11 h-11 rounded-xl bg-yellow-100 text-yellow-700
                        flex items-center justify-center">
                <i class="fas fa-chart-pie text-lg"></i>
            </div>

            <div>
                <h2 class="text-xl font-bold text-slate-800">
                    Vue générale des statistiques
                </h2>

                <p class="text-sm text-slate-500">
                    Inventaire des produits du Lounge
                </p>
            </div>
        </div>
    </div>


    {{-- RÉSUMÉ GÉNÉRAL --}}
    <div class="page-section grid grid-cols-1 md:grid-cols-2 gap-5">

        {{-- TOTAL FOODS --}}
        <div class="stat-card bg-white border border-slate-200
                    rounded-xl p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider
                              text-slate-500">
                        Total Foods
                    </p>

                    <h3 class="text-4xl font-bold text-slate-900 mt-3">
                        {{ $totalFoods }}
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Plats enregistrés
                    </p>
                </div>

                <div class="stat-icon w-14 h-14 rounded-xl bg-yellow-100
                            text-yellow-700 flex items-center justify-center">
                    <i class="fas fa-utensils text-2xl"></i>
                </div>

            </div>

            <div class="mt-5 h-1 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-yellow-400 rounded-full w-full"></div>
            </div>
        </div>


        {{-- TOTAL DRINKS --}}
        <div class="stat-card bg-white border border-slate-200
                    rounded-xl p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider
                              text-slate-500">
                        Total Drinks
                    </p>

                    <h3 class="text-4xl font-bold text-slate-900 mt-3">
                        {{ $totalDrinks }}
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Boissons enregistrées
                    </p>
                </div>

                <div class="stat-icon w-14 h-14 rounded-xl bg-slate-100
                            text-slate-800 flex items-center justify-center">
                    <i class="fas fa-glass-water text-2xl"></i>
                </div>

            </div>

            <div class="mt-5 h-1 bg-slate-100 rounded-full overflow-hidden">
                <div class="h-full bg-slate-800 rounded-full w-full"></div>
            </div>
        </div>

    </div>


    {{-- SECTION FOODS --}}
    <section class="page-section bg-white border border-slate-200
                    rounded-xl shadow-sm overflow-hidden">

        {{-- EN-TÊTE DE SECTION --}}
        <div class="px-6 py-5 border-b border-slate-200
                    flex flex-wrap items-center justify-between gap-3">

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-yellow-100
                            text-yellow-700 flex items-center justify-center">
                    <i class="fas fa-utensils"></i>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Foods
                    </h2>

                    <p class="text-xs text-slate-500">
                        Répartition des plats par catégorie
                    </p>
                </div>
            </div>

            <span class="text-sm font-semibold text-slate-700">
                {{ $foodStats->count() }} catégorie(s)
            </span>
        </div>


        {{-- CATÉGORIES --}}
        <div class="p-6">

            @if($foodStats->isNotEmpty())

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    @foreach($foodStats as $dishType => $count)

                        <div class="category-card border border-slate-200
                                    rounded-lg p-5">

                            <div class="flex items-center justify-between gap-3">

                                <div class="min-w-0">
                                    <p class="text-xs text-slate-500
                                              font-semibold uppercase tracking-wide">
                                        Catégorie
                                    </p>

                                    <h3 class="text-base font-bold text-slate-900
                                               mt-2 break-words">
                                        {{ $dishType }}
                                    </h3>
                                </div>

                                <div class="flex-shrink-0 w-12 h-12 rounded-lg
                                            bg-yellow-100 text-yellow-800
                                            flex items-center justify-center">
                                    <i class="fas fa-bowl-food text-lg"></i>
                                </div>

                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-100
                                        flex items-end justify-between">

                                <span class="text-sm text-slate-500">
                                    Nombre de produits
                                </span>

                                <span class="text-2xl font-bold text-slate-900">
                                    {{ $count }}
                                </span>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="py-10 text-center">
                    <i class="fas fa-utensils text-3xl text-slate-300"></i>

                    <p class="text-sm font-medium text-slate-500 mt-3">
                        Aucun plat enregistré dans le Lounge.
                    </p>
                </div>

            @endif

        </div>
    </section>


    {{-- SECTION DRINKS --}}
    <section class="page-section bg-white border border-slate-200
                    rounded-xl shadow-sm overflow-hidden">

        {{-- EN-TÊTE DE SECTION --}}
        <div class="px-6 py-5 border-b border-slate-200
                    flex flex-wrap items-center justify-between gap-3">

            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-slate-100
                            text-slate-800 flex items-center justify-center">
                    <i class="fas fa-glass-water"></i>
                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-900">
                        Drinks
                    </h2>

                    <p class="text-xs text-slate-500">
                        Répartition des boissons par catégorie
                    </p>
                </div>
            </div>

            <span class="text-sm font-semibold text-slate-700">
                {{ $drinkStats->count() }} catégorie(s)
            </span>
        </div>


        {{-- CATÉGORIES --}}
        <div class="p-6">

            @if($drinkStats->isNotEmpty())

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                    @foreach($drinkStats as $dishType => $count)

                        <div class="category-card border border-slate-200
                                    rounded-lg p-5">

                            <div class="flex items-center justify-between gap-3">

                                <div class="min-w-0">
                                    <p class="text-xs text-slate-500
                                              font-semibold uppercase tracking-wide">
                                        Catégorie
                                    </p>

                                    <h3 class="text-base font-bold text-slate-900
                                               mt-2 break-words">
                                        {{ $dishType }}
                                    </h3>
                                </div>

                                <div class="flex-shrink-0 w-12 h-12 rounded-lg
                                            bg-slate-100 text-slate-800
                                            flex items-center justify-center">
                                    <i class="fas fa-glass-water text-lg"></i>
                                </div>

                            </div>

                            <div class="mt-5 pt-4 border-t border-slate-100
                                        flex items-end justify-between">

                                <span class="text-sm text-slate-500">
                                    Nombre de produits
                                </span>

                                <span class="text-2xl font-bold text-slate-900">
                                    {{ $count }}
                                </span>

                            </div>

                        </div>

                    @endforeach

                </div>

            @else

                <div class="py-10 text-center">
                    <i class="fas fa-glass-water text-3xl text-slate-300"></i>

                    <p class="text-sm font-medium text-slate-500 mt-3">
                        Aucune boisson enregistrée dans le Lounge.
                    </p>
                </div>

            @endif

        </div>
    </section>

</div>

@endsection
