@extends('dashboard.layout')

@section('title', 'Statistiques | Hewa Bora')

@section('page-heading', 'Statistiques')

@push('styles')
<style>
    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .page-section {
        animation: slideUp .6s ease-out both;
    }

    .stat-card {
        transition: all .25s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 25px rgba(15, 23, 42, .08);
    }

    .stat-icon {
        transition: transform .25s ease;
    }

    .stat-card:hover .stat-icon {
        transform: scale(1.12);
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

    <!-- INTRODUCTION -->
    <div class="page-section">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-11 h-11 rounded-xl bg-blue-50 text-blue-600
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


    <!-- STATISTIQUES GÉNÉRALES -->
    <div class="page-section grid grid-cols-1 sm:grid-cols-2 gap-5">

        <!-- TOTAL FOODS -->
        <div class="stat-card bg-white border border-slate-200
                    rounded-2xl p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-semibold text-slate-500 uppercase">
                        Total Foods
                    </p>

                    <h3 class="text-3xl font-bold text-green-600 mt-3">
                        {{ $totalFoods }}
                    </h3>

                    <p class="text-xs text-slate-400 mt-2">
                        Plats disponibles au Lounge
                    </p>
                </div>

                <div class="stat-icon w-14 h-14 rounded-2xl
                            bg-green-50 text-green-600
                            flex items-center justify-center">

                    <i class="fas fa-utensils text-2xl"></i>

                </div>

            </div>
        </div>


        <!-- TOTAL DRINKS -->
        <div class="stat-card bg-white border border-slate-200
                    rounded-2xl p-6 shadow-sm">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-semibold text-slate-500 uppercase">
                        Total Drinks
                    </p>

                    <h3 class="text-3xl font-bold text-purple-600 mt-3">
                        {{ $totalDrinks }}
                    </h3>

                    <p class="text-xs text-slate-400 mt-2">
                        Boissons disponibles au Lounge
                    </p>
                </div>

                <div class="stat-icon w-14 h-14 rounded-2xl
                            bg-purple-50 text-purple-600
                            flex items-center justify-center">

                    <i class="fas fa-cocktail text-2xl"></i>

                </div>

            </div>
        </div>

    </div>


    <!-- FOODS -->
    <section class="page-section space-y-4">

        <div class="flex items-center justify-between">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-green-50
                            text-green-600 flex items-center justify-center">

                    <i class="fas fa-utensils"></i>

                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Foods
                    </h2>

                    <p class="text-xs text-slate-500">
                        Répartition des plats par catégorie
                    </p>
                </div>

            </div>

            <span class="px-3 py-2 rounded-lg bg-green-50
                         text-green-700 text-xs font-semibold">
                {{ $foodStats->count() }} catégorie(s)
            </span>

        </div>


        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">

            @forelse($foodStats as $dishType => $count)

                <div class="stat-card bg-white border border-slate-200
                            rounded-2xl p-5 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div class="w-10 h-10 rounded-xl bg-green-50
                                    text-green-600 flex items-center justify-center">

                            <i class="fas fa-bowl-food"></i>

                        </div>

                        <span class="text-xs font-semibold text-green-600
                                     bg-green-50 px-2.5 py-1 rounded-lg">
                            FOOD
                        </span>

                    </div>

                    <h3 class="text-base font-bold text-slate-700 mt-4">
                        {{ $dishType }}
                    </h3>

                    <div class="flex items-end gap-2 mt-2">

                        <span class="text-3xl font-bold text-slate-800">
                            {{ $count }}
                        </span>

                        <span class="text-xs text-slate-400 mb-1">
                            produit(s)
                        </span>

                    </div>

                    <div class="h-1.5 bg-slate-100 rounded-full mt-4 overflow-hidden">
                        <div class="h-full bg-green-500 rounded-full"
                             style="width: {{ $totalFoods > 0 ? ($count / $totalFoods) * 100 : 0 }}%">
                        </div>
                    </div>

                </div>

            @empty

                <div class="col-span-full bg-white border border-dashed
                            border-slate-300 rounded-2xl py-10 text-center">

                    <i class="fas fa-utensils text-3xl text-slate-300"></i>

                    <p class="text-sm font-medium text-slate-500 mt-3">
                        Aucun plat enregistré dans le Lounge.
                    </p>

                </div>

            @endforelse

        </div>

    </section>


    <!-- DRINKS -->
    <section class="page-section space-y-4">

        <div class="flex items-center justify-between">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-purple-50
                            text-purple-600 flex items-center justify-center">

                    <i class="fas fa-cocktail"></i>

                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Drinks
                    </h2>

                    <p class="text-xs text-slate-500">
                        Répartition des boissons par catégorie
                    </p>
                </div>

            </div>

            <span class="px-3 py-2 rounded-lg bg-purple-50
                         text-purple-700 text-xs font-semibold">
                {{ $drinkStats->count() }} catégorie(s)
            </span>

        </div>


        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">

            @forelse($drinkStats as $dishType => $count)

                <div class="stat-card bg-white border border-slate-200
                            rounded-2xl p-5 shadow-sm">

                    <div class="flex items-center justify-between">

                        <div class="w-10 h-10 rounded-xl bg-purple-50
                                    text-purple-600 flex items-center justify-center">

                            <i class="fas fa-glass-water"></i>

                        </div>

                        <span class="text-xs font-semibold text-purple-600
                                     bg-purple-50 px-2.5 py-1 rounded-lg">
                            DRINK
                        </span>

                    </div>

                    <h3 class="text-base font-bold text-slate-700 mt-4">
                        {{ $dishType }}
                    </h3>

                    <div class="flex items-end gap-2 mt-2">

                        <span class="text-3xl font-bold text-slate-800">
                            {{ $count }}
                        </span>

                        <span class="text-xs text-slate-400 mb-1">
                            produit(s)
                        </span>

                    </div>

                    <div class="h-1.5 bg-slate-100 rounded-full mt-4 overflow-hidden">
                        <div class="h-full bg-purple-500 rounded-full"
                             style="width: {{ $totalDrinks > 0 ? ($count / $totalDrinks) * 100 : 0 }}%">
                        </div>
                    </div>

                </div>

            @empty

                <div class="col-span-full bg-white border border-dashed
                            border-slate-300 rounded-2xl py-10 text-center">

                    <i class="fas fa-cocktail text-3xl text-slate-300"></i>

                    <p class="text-sm font-medium text-slate-500 mt-3">
                        Aucune boisson enregistrée dans le Lounge.
                    </p>

                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection
