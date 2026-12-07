@extends('dashboard.layout')

@section('title', 'Modifier un Produit | Hewa Bora')

@section('page-heading', 'Modifier un produit')

@push('styles')
<style>
    .form-card {
        animation: slideUp 0.6s ease-out both;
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

    .form-input {
        transition: border-color 0.2s ease,
                    box-shadow 0.2s ease,
                    background 0.2s ease;
    }

    .form-input:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15);
        outline: none;
        background: #ffffff;
    }

    .dish-option {
        transition: background 0.2s ease,
                    border-color 0.2s ease,
                    box-shadow 0.2s ease,
                    transform 0.2s ease;
    }

    .dish-option:hover {
        background: #fffbeb;
        border-color: #fbbf24;
        transform: translateY(-2px);
    }

    .dish-option:has(input:checked) {
        background: #fef3c7;
        border-color: #f59e0b;
        box-shadow: 0 0 0 2px rgba(245, 158, 11, 0.12);
    }

    .main-button {
        transition: transform 0.2s ease,
                    box-shadow 0.2s ease,
                    background 0.2s ease;
    }

    .main-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(217, 119, 6, 0.2);
    }

    .main-button:active {
        transform: translateY(0);
    }

    .back-button {
        transition: background 0.2s ease,
                    transform 0.2s ease;
    }

    .back-button:hover {
        transform: translateX(-2px);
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

<div class="max-w-5xl mx-auto">

    <!-- En-tête de la page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-7">

        <div>
            {{-- <p class="text-sm font-semibold text-amber-600 uppercase tracking-wider mb-2">
                Gestion des produits
            </p>

            <h1 class="text-2xl sm:text-3xl font-bold text-slate-800">
                Modifier un produit
            </h1>

            <p class="text-slate-500 mt-2 text-sm">
                Modifiez les informations du produit puis enregistrez vos changements.
            </p> --}}
        </div>

        <a
            href="{{ url()->previous() }}"
            class="back-button inline-flex items-center justify-center gap-2
                   bg-white border border-slate-200 text-slate-600
                   hover:text-slate-900 hover:border-slate-300
                   font-medium px-4 py-2.5 rounded-xl shadow-sm"
        >
            <i class="fas fa-arrow-left text-sm"></i>
            Retour
        </a>

    </div>


    <!-- Formulaire -->
    <div class="form-card bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

        <!-- Bande décorative -->
        <div class="h-1 bg-gradient-to-r from-amber-400 via-amber-500 to-yellow-300"></div>

        <div class="p-5 sm:p-8">

            <form
                action="{{ route('products.update', $product->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-6"
                id="updateProductForm"
            >

                @csrf
                @method('PUT')


                <!-- Informations générales -->
                <div>

                    <div class="flex items-center gap-2 mb-5">

                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600
                                     flex items-center justify-center font-bold text-sm">
                            01
                        </span>

                        <h2 class="font-semibold text-slate-800">
                            Informations du produit
                        </h2>

                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <!-- Nom -->
                        <div>

                            <label
                                for="name"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Nom du produit
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $product->name ?? '') }}"
                                placeholder="Ex : Mojito Spécial"
                                required
                                class="form-input w-full rounded-xl border border-slate-200
                                       bg-slate-50 px-4 py-3 text-slate-800
                                       placeholder:text-slate-400"
                            >

                        </div>


                        <!-- Prix -->
                        <div>

                            <label
                                for="price"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Prix ($)
                            </label>

                            <div class="relative">

                                <input
                                    type="number"
                                    name="price"
                                    id="price"
                                    value="{{ old('price', $product->price ?? '') }}"
                                    placeholder="Ex : 12"
                                    min="0"
                                    step="0.01"
                                    required
                                    class="form-input w-full rounded-xl border border-slate-200
                                           bg-slate-50 px-4 py-3 pr-12 text-slate-800
                                           placeholder:text-slate-400"
                                >

                                <span class="absolute right-4 top-1/2 -translate-y-1/2
                                             text-sm font-semibold text-slate-400">
                                    $
                                </span>

                            </div>

                        </div>


                        <!-- Zone -->
                        <div>

                            <label
                                for="area"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Zone
                            </label>

                            <select
                                name="area"
                                id="area"
                                required
                                class="form-input w-full rounded-xl border border-slate-200
                                       bg-slate-50 px-4 py-3 text-slate-800"
                            >

                                <option value="">-- Choisir une zone --</option>

                                <option
                                    value="lounge"
                                    {{ old('area', $product->area ?? '') == 'lounge' ? 'selected' : '' }}
                                >
                                    Lounge Bar
                                </option>

                                <option
                                    value="night"
                                    {{ old('area', $product->area ?? '') == 'night' ? 'selected' : '' }}
                                >
                                    Night Club
                                </option>

                            </select>

                        </div>


                        <!-- Catégorie -->
                        <div>

                            <label
                                for="category"
                                class="block text-sm font-medium text-slate-700 mb-2"
                            >
                                Catégorie
                            </label>

                            <select
                                name="category"
                                id="category"
                                required
                                class="form-input w-full rounded-xl border border-slate-200
                                       bg-slate-50 px-4 py-3 text-slate-800"
                            >

                                <option value="">-- Choisir une catégorie --</option>

                                <option
                                    value="drink"
                                    {{ old('category', $product->category ?? '') == 'drink' ? 'selected' : '' }}
                                >
                                    Drink
                                </option>

                                <option
                                    value="food"
                                    {{ old('category', $product->category ?? '') == 'food' ? 'selected' : '' }}
                                >
                                    Food
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


                <!-- Type de produit -->
                <div class="border-t border-slate-100 pt-6">

                    <div class="flex items-center justify-between gap-3 mb-4">

                        <div class="flex items-center gap-2">

                            <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600
                                         flex items-center justify-center font-bold text-sm">
                                02
                            </span>

                            <h2 class="font-semibold text-slate-800">
                                Type de produit
                            </h2>

                        </div>

                        <span
                            id="dish-counter"
                            class="text-xs text-slate-400"
                        ></span>

                    </div>


                    <p class="text-sm text-slate-500 mb-4">
                        Sélectionnez le type correspondant à votre produit.
                    </p>


                    <div
                        id="dish-options"
                        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3"
                    ></div>


                    <p
                        id="dish-message"
                        class="hidden text-sm text-amber-600 mt-3"
                    >
                        Veuillez d'abord choisir une catégorie.
                    </p>

                </div>


                <!-- Boutons -->
                <div class="border-t border-slate-100 pt-6 flex flex-col-reverse
                            sm:flex-row sm:justify-end gap-3">

                    <a
                        href="{{ url()->previous() }}"
                        class="inline-flex items-center justify-center gap-2
                               px-5 py-3 rounded-xl border border-slate-200
                               text-slate-600 hover:bg-slate-50 font-medium transition"
                    >
                        <i class="fas fa-times text-sm"></i>
                        Annuler
                    </a>


                    <button
                        type="submit"
                        class="main-button inline-flex items-center justify-center gap-2
                               bg-amber-500 hover:bg-amber-400 text-slate-900
                               font-semibold px-6 py-3 rounded-xl shadow-sm"
                    >
                        <i class="fas fa-save"></i>
                        Mettre à jour le produit
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const categorySelect = document.getElementById('category');
    const dishContainer = document.getElementById('dish-options');
    const dishCounter = document.getElementById('dish-counter');
    const dishMessage = document.getElementById('dish-message');

    const currentDish = @json(old('dish_type', $product->dish_type ?? ''));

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
            'Petit  Beers',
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
        dishCounter.textContent = '';

        if (!selectedCategory || !dishes[selectedCategory]) {

            dishMessage.classList.remove('hidden');

            return;
        }

        dishMessage.classList.add('hidden');

        const selectedDishes = dishes[selectedCategory];

        dishCounter.textContent = selectedDishes.length + ' types disponibles';


        selectedDishes.forEach((dish, index) => {

            const label = document.createElement('label');

            label.className =
                'dish-option flex items-center gap-3 p-3 rounded-xl ' +
                'border border-slate-200 bg-slate-50 cursor-pointer';

            label.style.animation = 'slideUp 0.35s ease-out both';
            label.style.animationDelay = (index * 15) + 'ms';


            const input = document.createElement('input');

            input.type = 'radio';
            input.name = 'dish_type';
            input.value = dish;
            input.required = true;

            input.className = 'w-4 h-4 accent-amber-500 shrink-0';

            if (currentDish === dish) {
                input.checked = true;
            }


            const span = document.createElement('span');

            span.className = 'text-sm font-medium text-slate-700';
            span.textContent = dish;


            label.appendChild(input);
            label.appendChild(span);

            dishContainer.appendChild(label);

        });

    }


    categorySelect.addEventListener('change', updateDishOptions);

    updateDishOptions();


    // Message de succès après modification
    @if (session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Modification réussie !',
            text: @json(session('success')),
            confirmButtonText: 'Parfait',
            confirmButtonColor: '#d97706'
        });
    @endif


    // Messages d'erreur de validation Laravel
    @if ($errors->any())
        const validationErrors = @json($errors->all());

        const errorList = document.createElement('ul');

        errorList.style.textAlign = 'left';
        errorList.style.paddingLeft = '20px';
        errorList.style.marginTop = '10px';

        validationErrors.forEach(function(error) {
            const item = document.createElement('li');

            item.textContent = error;
            item.style.marginBottom = '6px';

            errorList.appendChild(item);
        });

        Swal.fire({
            icon: 'error',
            title: 'Modification impossible',
            html: errorList,
            confirmButtonText: 'Compris',
            confirmButtonColor: '#d97706'
        });
    @endif

</script>

@endpush
