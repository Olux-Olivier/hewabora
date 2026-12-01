
@extends('dashboard.layout')

@section('title', 'Ajouter un Produit | HewaBora')

@section('page-heading', 'Ajouter un produit')

@push('styles')
<style>
    /* Apparition des éléments */
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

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

    .page-header {
        animation: fadeIn .6s ease both;
    }

    .form-card {
        opacity: 0;
        animation: slideUp .7s cubic-bezier(.22, 1, .36, 1) both;
    }

    .delay-1 { animation-delay: .1s; }

    /* Champs du formulaire */
    .form-input {
        transition: border-color .2s ease,
                    box-shadow .2s ease,
                    background-color .2s ease;
    }

    .form-input:focus {
        border-color: #d97706;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, .12);
        background-color: #fff;
        outline: none;
    }

    /* Options des catégories */
    .dish-option {
        transition: background-color .2s ease,
                    border-color .2s ease,
                    transform .2s ease;
    }

    .dish-option:hover {
        transform: translateY(-2px);
        border-color: #f59e0b;
        background-color: #fffbeb;
    }

    .dish-option:has(input:checked) {
        background-color: #fffbeb;
        border-color: #d97706;
        color: #92400e;
    }

    /* Boutons */
    .main-button {
        transition: transform .2s ease,
                    box-shadow .2s ease,
                    background-color .2s ease;
    }

    .main-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(217, 119, 6, .18);
    }

    .main-button:active {
        transform: scale(.98);
    }

    .cancel-button {
        transition: all .2s ease;
    }

    .cancel-button:hover {
        transform: translateY(-2px);
        background-color: #f1f5f9;
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }

        .form-card {
            opacity: 1;
        }
    }
</style>
@endpush

@section('content')

<div class="space-y-7">

    <!-- TITRE ET INTRODUCTION -->
    <div class="page-header">

        <div class="flex items-center gap-3">

            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i class="fa-solid fa-box-open text-xl"></i>
            </div>

            <div>
                <p class="text-sm font-medium text-amber-600 mb-1">
                    Catalogue des produits
                </p>

                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                    Ajouter un produit
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Complétez les informations pour enregistrer un nouvel article.
                </p>
            </div>

        </div>

    </div>

    <!-- FORMULAIRE -->
    <div class="form-card delay-1 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <form action="{{ route('products.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <!-- EN-TÊTE DU FORMULAIRE -->
            <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">

                <div class="flex items-center gap-3">

                    <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>

                    <div>
                        <h3 class="font-semibold text-slate-900">
                            Informations du produit
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            Les champs marqués d'un astérisque sont obligatoires.
                        </p>
                    </div>

                </div>

            </div>

            <div class="p-6">

                <!-- ERREURS DE VALIDATION -->
                @if($errors->any())

                    <div class="mb-6 p-4 rounded-xl border border-red-200 bg-red-50">

                        <div class="flex items-center gap-2 text-red-700 font-semibold text-sm mb-2">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            Vérifiez les informations saisies
                        </div>

                        <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>

                @endif

                <!-- CHAMPS PRINCIPAUX -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-6 gap-y-5">

                    <!-- NOM -->
                    <div>

                        <label for="name"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Nom du produit <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">

                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                <i class="fa-solid fa-tag"></i>
                            </span>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                class="form-input w-full rounded-lg border border-slate-300 pl-11 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400"
                                placeholder="Ex : Mojito Spécial"
                                required
                            >

                        </div>

                        @error('name')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- PRIX -->
                    <div>

                        <label for="price"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Prix ($) <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">

                            <input
                                type="number"
                                name="price"
                                id="price"
                                value="{{ old('price') }}"
                                min="0"
                                step="1"
                                class="form-input w-full rounded-lg border border-slate-300 px-4 py-3 pr-14 text-sm text-slate-800 placeholder-slate-400"
                                placeholder="Ex : 15"
                                required
                            >

                            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">
                                USD
                            </span>

                        </div>

                        @error('price')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- ZONE -->
                    <div>

                        <label for="area"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Zone <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="area"
                            id="area"
                            class="form-input w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-700 bg-white"
                            required
                        >

                            <option value="">Choisir une zone</option>

                            <option value="lounge" {{ old('area') === 'lounge' ? 'selected' : '' }}>
                                Lounge Bar
                            </option>

                            <option value="night" {{ old('area') === 'night' ? 'selected' : '' }}>
                                Night Club
                            </option>

                        </select>

                        @error('area')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                    <!-- CATÉGORIE -->
                    <div>

                        <label for="category"
                               class="block text-sm font-medium text-slate-700 mb-2">
                            Catégorie <span class="text-red-500">*</span>
                        </label>

                        <select
                            name="category"
                            id="category"
                            class="form-input w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-700 bg-white"
                            required
                        >

                            <option value="">Choisir une catégorie</option>

                            <option value="drink" {{ old('category') === 'drink' ? 'selected' : '' }}>
                                Drink
                            </option>

                            <option value="food" {{ old('category') === 'food' ? 'selected' : '' }}>
                                Food
                            </option>

                        </select>

                        @error('category')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                </div>

                <!-- TYPE DE PRODUIT -->
                <div class="mt-7 pt-6 border-t border-slate-200">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">

                        <div>
                            <label class="block text-sm font-semibold text-slate-800">
                                Type de produit <span class="text-red-500">*</span>
                            </label>

                            <p class="text-xs text-slate-500 mt-1">
                                Choisissez le type correspondant à la catégorie.
                            </p>
                        </div>

                        <span id="dish-counter"
                              class="text-xs text-slate-400">
                            Aucun type sélectionné
                        </span>

                    </div>

                    <div id="dish-options"
                         class="flex flex-wrap gap-2">

                        <p class="text-sm text-slate-400">
                            Sélectionnez d'abord une catégorie.
                        </p>

                    </div>

                    @error('dish_type')
                        <p class="text-xs text-red-600 mt-2">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            <!-- ACTIONS -->
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">

                <a href="{{ url()->previous() }}"
                   class="cancel-button inline-flex items-center justify-center px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-slate-600 text-sm font-medium">

                    <i class="fa-solid fa-xmark mr-2"></i>
                    Annuler

                </a>

                <button type="submit"
                        class="main-button inline-flex items-center justify-center px-6 py-2.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold">

                    <i class="fa-solid fa-check mr-2"></i>
                    Enregistrer le produit

                </button>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')
<script>
    const categorySelect = document.getElementById('category');
    const dishContainer = document.getElementById('dish-options');
    const dishCounter = document.getElementById('dish-counter');

    const oldDishType = @json(old('dish_type'));

    const dishes = {
        drink: [
            'Boissons Gazeuses et Eau',
            'Jus Frais Naturel',
            'Smoothies',
            'Milk Shakes',
            'Boissons Chaudes',
            'Classique Cocktail',
            'Cocktail Maison',
            'Mocktails non-Alcool',
            'Petit Beers',
            'Grandes Beers',
            'Beers Importes',
            'Vodka',
            'Whisky',
            'RUM',
            'GIN',
            'Tequila',
            'Liqueur',
            'Cognac',
            'Champangne',
            'Vin Rouge',
            'Vin Blanc',
            'Crème Liquer',
            'Shots Measures 30ml',
            'Shot Special',
            'CIGARETTES/Cigars',
            'Sheesha'
        ],

        food: [
            'Salades',
            'Entrées',
            'Soups',
            'BBQ',
            'Hamburgers',
            'Pizza',
            'Pain Plat',
            'Shawarma',
            'Pain Sandwich',
            'Plat Congolais',
            'Pasta',
            'Plat Principal',
            'Fruits de Mer',
            'Accompagnment',
            'Sauce au choix',
            'Desserts',
            'Night one',
            'Night two'
        ]
    };

    function updateDishOptions() {
        const selectedCategory = categorySelect.value;

        dishContainer.innerHTML = '';
        dishCounter.textContent = 'Aucun type sélectionné';

        if (!selectedCategory || !dishes[selectedCategory]) {
            dishContainer.innerHTML = `
                <p class="text-sm text-slate-400">
                    Sélectionnez d'abord une catégorie.
                </p>
            `;
            return;
        }

        dishes[selectedCategory].forEach((dish) => {

            const label = document.createElement('label');

            label.className =
                'dish-option inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-200 bg-white text-sm text-slate-600 cursor-pointer';

            const input = document.createElement('input');

            input.type = 'radio';
            input.name = 'dish_type';
            input.value = dish;
            input.required = true;
            input.className = 'text-amber-600 focus:ring-amber-500';

            if (oldDishType === dish) {
                input.checked = true;
                dishCounter.textContent = '1 type sélectionné';
            }

            input.addEventListener('change', () => {
                dishCounter.textContent = '1 type sélectionné';
            });

            const span = document.createElement('span');
            span.textContent = dish;

            label.appendChild(input);
            label.appendChild(span);

            dishContainer.appendChild(label);
        });
    }

    categorySelect.addEventListener('change', function () {
        // Réinitialiser le type si la catégorie change
        updateDishOptions();
    });

    // Restaurer les choix après une erreur de validation
    if (categorySelect.value) {
        updateDishOptions();
    }
</script>
@endpush
