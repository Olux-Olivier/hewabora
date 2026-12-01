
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
        animation: slideUp 0.6s ease-out both;
    }

    .add-button {
        transition: all 0.25s ease;
    }

    .add-button:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 8px 20px rgba(22, 163, 74, 0.2);
    }

    .add-button:active {
        transform: translateY(0) scale(0.99);
    }

    .table-container {
        animation: slideUp 0.7s ease-out both;
        animation-delay: 0.12s;
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: 0.01ms !important;
            transition-duration: 0.01ms !important;
        }
    }
</style>
@endpush


@section('content')

<div class="max-w-7xl mx-auto space-y-6">

    <!-- En-tête de la page -->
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
                Foods Night
            </h1>

            <p class="text-sm text-slate-500 mt-2">
                Gérez les repas et articles disponibles dans l'espace Night Club.
            </p>

        </div>


        <!-- Ajouter un article -->
        <a
            href="{{ url('/form') }}"
            class="add-button inline-flex items-center justify-center gap-2
                   bg-green-600 hover:bg-green-700 text-white
                   font-semibold px-5 py-3 rounded-xl shadow-sm"
        >
            <i class="fas fa-plus"></i>
            <span>Ajouter un article</span>
        </a>

    </div>


    <!-- Tableau des produits -->
    <div class="table-container bg-white border border-slate-200
                rounded-2xl shadow-sm overflow-hidden">

        <div class="h-1 bg-gradient-to-r from-green-500 via-green-600 to-emerald-400"></div>

        <div class="p-4 sm:p-6">

            <div class="flex items-center gap-2 mb-5">

                <span class="w-8 h-8 rounded-lg bg-green-50 text-green-600
                             flex items-center justify-center">
                    <i class="fas fa-list text-sm"></i>
                </span>

                <div>
                    <h2 class="font-semibold text-slate-800">
                        Liste des articles
                    </h2>

                    <p class="text-xs text-slate-500">
                        Produits enregistrés dans la catégorie Foods Night
                    </p>
                </div>

            </div>

            <x-product-table :products="$foodProducts" />

        </div>

    </div>

</div>

@endsection
