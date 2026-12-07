
@extends('dashboard.layout')

@section('title', 'Ajouter un produit | HewaBora')

@section('page-heading', 'Ajout produit')

@push('styles')
<style>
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

    .page-header {
        animation: fadeIn .5s ease both;
    }

    .form-card,
    .cart-card {
        opacity: 0;
        animation: slideUp .6s cubic-bezier(.22, 1, .36, 1) both;
    }

    .delay-1 { animation-delay: .1s; }
    .delay-2 { animation-delay: .2s; }

    .form-input {
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .form-input:focus {
        border-color: #d97706;
        box-shadow: 0 0 0 3px rgba(217, 119, 6, .12);
        outline: none;
    }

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

    .main-button {
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .main-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 18px rgba(217, 119, 6, .18);
    }

    .main-button:active {
        transform: scale(.98);
    }

    .remove-button {
        transition: all .2s ease;
    }

    .remove-button:hover {
        transform: scale(1.08);
    }

    .cart-row {
        animation: slideUp .3s ease both;
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }

        .form-card,
        .cart-card {
            opacity: 1;
        }
    }
</style>
@endpush


@section('content')

<div class="space-y-6">

    <!-- TITRE -->
    <div class="page-header">

        <div class="flex items-center gap-3">

            {{-- <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <i class="fa-solid fa-boxes-stacked text-xl"></i>
            </div>

            <div>
                <p class="text-sm font-medium text-amber-600 mb-1">
                    Catalogue des produits
                </p>

                <h1 class="text-xl sm:text-2xl font-bold text-slate-900">
                    Gestion des produits
                </h1>

                <p class="text-sm text-slate-500 mt-1">
                    Préparez plusieurs produits avant leur enregistrement.
                </p>
            </div> --}}

        </div>

    </div>


    <!-- PANIER MOBILE -->
    <div class="lg:hidden bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

        <button
            type="button"
            id="mobile-cart-toggle"
            class="w-full flex items-center justify-between p-4"
        >

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                    <i class="fa-solid fa-cart-shopping"></i>
                </div>

                <div class="text-left">
                    <p class="font-semibold text-slate-800">Mon panier</p>

                    <p id="mobile-cart-summary" class="text-xs text-slate-500">
                        0 produit en attente
                    </p>
                </div>

            </div>

            <div class="flex items-center gap-3">

                <span id="mobile-cart-badge"
                      class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">
                    0
                </span>

                <i id="mobile-cart-chevron"
                   class="fa-solid fa-chevron-down text-slate-400 transition-transform"></i>

            </div>

        </button>

        <div id="mobile-cart-content" class="hidden border-t border-slate-200">

            <div id="mobile-cart-list" class="p-4 space-y-3"></div>

        </div>

    </div>


    <!-- DEUX COLONNES -->
    <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 items-start">


        <!-- FORMULAIRE À GAUCHE -->
        <div class="lg:col-span-2 form-card delay-1 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

            <div class="px-5 py-4 border-b border-slate-200 bg-slate-50">

                <div class="flex items-center gap-3">

                    <div class="w-9 h-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                        <i class="fa-solid fa-clipboard-list"></i>
                    </div>

                    <div>
                        <h3 class="font-semibold text-slate-900">
                            Nouveau produit
                        </h3>

                        <p class="text-xs text-slate-500 mt-1">
                            Remplissez les informations.
                        </p>
                    </div>

                </div>

            </div>


            <form id="product-entry-form">

                <div class="p-5">

                    <!-- ERREURS LARAVEL -->
                    @if($errors->any())

                        <div class="mb-5 p-4 rounded-xl border border-red-200 bg-red-50">

                            <div class="flex items-center gap-2 text-red-700 font-semibold text-sm mb-2">
                                <i class="fa-solid fa-circle-exclamation"></i>
                                Vérifiez les informations
                            </div>

                            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>

                        </div>

                    @endif


                    <div class="space-y-4">

                        <!-- NOM -->
                        <div>

                            <label for="name" class="block text-sm font-medium text-slate-700 mb-2">
                                Nom du produit <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">

                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                                    <i class="fa-solid fa-tag"></i>
                                </span>

                                <input
                                    type="text"
                                    id="name"
                                    class="form-input w-full rounded-lg border border-slate-300 pl-11 pr-4 py-3 text-sm text-slate-800 placeholder-slate-400"
                                    placeholder="Ex : Mojito Spécial"
                                    required
                                >

                            </div>

                        </div>


                        <!-- PRIX -->
                        <div>

                            <label for="price" class="block text-sm font-medium text-slate-700 mb-2">
                                Prix ($) <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">

                                <input
                                    type="number"
                                    id="price"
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

                        </div>


                        <!-- ZONE -->
                        <div>

                            <label for="area" class="block text-sm font-medium text-slate-700 mb-2">
                                Zone <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="area"
                                class="form-input w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-700 bg-white"
                                required
                            >

                                <option value="">Choisir une zone</option>

                                <option value="lounge">Lounge Bar</option>

                                <option value="night">Night Club</option>

                            </select>

                        </div>


                        <!-- CATÉGORIE -->
                        <div>

                            <label for="category" class="block text-sm font-medium text-slate-700 mb-2">
                                Catégorie <span class="text-red-500">*</span>
                            </label>

                            <select
                                id="category"
                                class="form-input w-full rounded-lg border border-slate-300 px-4 py-3 text-sm text-slate-700 bg-white"
                                required
                            >

                                <option value="">Choisir une catégorie</option>

                                <option value="drink">Drink</option>

                                <option value="food">Food</option>

                            </select>

                        </div>

                    </div>


                    <!-- TYPE -->
                    <div class="mt-6 pt-5 border-t border-slate-200">

                        <div class="flex items-center justify-between gap-2 mb-3">

                            <div>
                                <label class="block text-sm font-semibold text-slate-800">
                                    Type de produit <span class="text-red-500">*</span>
                                </label>

                                <p class="text-xs text-slate-500 mt-1">
                                    Choisissez un type.
                                </p>
                            </div>

                            <span id="dish-counter" class="text-xs text-slate-400">
                                Aucun type
                            </span>

                        </div>

                        <div id="dish-options" class="flex flex-wrap gap-2">

                            <p class="text-sm text-slate-400">
                                Sélectionnez une catégorie.
                            </p>

                        </div>

                    </div>

                </div>


                <!-- BOUTON AJOUTER -->
                <div class="px-5 py-4 bg-slate-50 border-t border-slate-200">

                    <button
                        type="submit"
                        class="main-button w-full inline-flex items-center justify-center px-5 py-3 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold"
                    >

                        <i class="fa-solid fa-cart-plus mr-2"></i>
                        Ajouter au panier

                    </button>

                </div>

            </form>

        </div>



        <!-- PANIER À DROITE -->
        <div class="lg:col-span-3 cart-card delay-2 bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden lg:sticky lg:top-4">

            <!-- EN-TÊTE -->
            <div class="px-5 py-4 border-b border-slate-200 bg-slate-50">

                <div class="flex items-center justify-between gap-3">

                    <div class="flex items-center gap-3">

                        <div class="w-10 h-10 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>

                        <div>
                            <h3 class="font-semibold text-slate-900">
                                Panier des produits
                            </h3>

                            <p class="text-xs text-slate-500 mt-1">
                                Produits en attente d'enregistrement.
                            </p>
                        </div>

                    </div>

                    <span id="cart-count"
                          class="inline-flex items-center justify-center px-3 py-1.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">
                        0 produit
                    </span>

                </div>

            </div>


            <!-- CONTENU -->
            <div class="p-5">

                <!-- PANIER VIDE -->
                <div id="empty-cart" class="py-12 text-center">

                    <div class="w-16 h-16 mx-auto rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                        <i class="fa-solid fa-basket-shopping text-2xl"></i>
                    </div>

                    <h4 class="text-sm font-semibold text-slate-700">
                        Votre panier est vide
                    </h4>

                    <p class="text-xs text-slate-400 mt-2">
                        Les produits ajoutés apparaîtront ici.
                    </p>

                </div>


                <!-- TABLEAU -->
                <div id="cart-table-container" class="hidden overflow-x-auto lg:max-h-[58vh] lg:overflow-y-auto">

                    <table class="w-full text-sm text-left">

                        <thead class="sticky top-0 bg-white z-10">

                            <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">

                                <th class="py-3 px-3 font-semibold">Produit</th>

                                <th class="py-3 px-3 font-semibold">Prix</th>

                                <th class="py-3 px-3 font-semibold">Zone</th>

                                <th class="py-3 px-3 font-semibold">Catégorie</th>

                                <th class="py-3 px-3 font-semibold">Type</th>

                                <th class="py-3 px-3 text-center font-semibold">Action</th>

                            </tr>

                        </thead>

                        <tbody id="cart-items"></tbody>

                    </table>

                </div>


                <!-- ACTIONS DU PANIER -->
                <div id="cart-footer" class="hidden mt-5 pt-5 border-t border-slate-200">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

                        <div>
                            <p class="text-xs text-slate-500">
                                Nombre de produits
                            </p>

                            <p id="cart-total-count" class="text-lg font-bold text-slate-900 mt-1">
                                0
                            </p>
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2">

                            <button
                                type="button"
                                id="clear-cart"
                                class="inline-flex items-center justify-center px-4 py-2.5 rounded-lg border border-red-200 text-red-600 hover:bg-red-50 text-sm font-medium transition"
                            >
                                <i class="fa-solid fa-trash-can mr-2"></i>
                                Vider
                            </button>

                            <button
                                type="button"
                                id="validate-cart"
                                class="main-button inline-flex items-center justify-center px-5 py-2.5 rounded-lg bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold"
                            >
                                <i class="fa-solid fa-check-circle mr-2"></i>
                                Valider les produits
                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- FORMULAIRE CACHÉ D'ENREGISTREMENT GROUPÉ -->
    <form
        id="validation-form"
        action="{{ route('products.store-multiple') }}"
        method="POST"
        class="hidden"
    >
        @csrf

        <div id="products-hidden-inputs"></div>

    </form>

</div>

@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const CART_KEY = 'hewabora_products_cart';

    const entryForm = document.getElementById('product-entry-form');
    const validationForm = document.getElementById('validation-form');
    const hiddenInputs = document.getElementById('products-hidden-inputs');

    const categorySelect = document.getElementById('category');
    const dishContainer = document.getElementById('dish-options');
    const dishCounter = document.getElementById('dish-counter');

    const cartItems = document.getElementById('cart-items');
    const cartCount = document.getElementById('cart-count');
    const cartTotalCount = document.getElementById('cart-total-count');

    const emptyCart = document.getElementById('empty-cart');
    const cartTableContainer = document.getElementById('cart-table-container');
    const cartFooter = document.getElementById('cart-footer');

    const validateButton = document.getElementById('validate-cart');
    const clearButton = document.getElementById('clear-cart');

    const mobileCartToggle = document.getElementById('mobile-cart-toggle');
    const mobileCartContent = document.getElementById('mobile-cart-content');
    const mobileCartList = document.getElementById('mobile-cart-list');
    const mobileCartBadge = document.getElementById('mobile-cart-badge');
    const mobileCartSummary = document.getElementById('mobile-cart-summary');
    const mobileCartChevron = document.getElementById('mobile-cart-chevron');


    // TYPES DE PRODUITS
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


    // RÉCUPÉRATION DU PANIER
    let cart = [];

    try {
        const savedCart = localStorage.getItem(CART_KEY);

        if (savedCart) {
            const parsedCart = JSON.parse(savedCart);

            if (Array.isArray(parsedCart)) {
                cart = parsedCart.filter(product =>
                    product &&
                    typeof product.name === 'string' &&
                    Number.isInteger(Number(product.price)) &&
                    Number(product.price) >= 0 &&
                    ['food', 'drink'].includes(product.category) &&
                    ['lounge', 'night'].includes(product.area) &&
                    typeof product.dish_type === 'string'
                );
            }
        }

    } catch (error) {
        console.error('Erreur de lecture du panier :', error);
        cart = [];
    }


    // SAUVEGARDE
    function saveCart() {
        try {
            localStorage.setItem(CART_KEY, JSON.stringify(cart));
        } catch (error) {
            console.error('Erreur de sauvegarde du panier :', error);

            Swal.fire({
                icon: 'error',
                title: 'Sauvegarde impossible',
                text: 'Le navigateur ne permet pas de conserver le panier. Vérifiez son espace de stockage.'
            });
        }
    }


    // TYPES SELON CATÉGORIE
    function updateDishOptions() {

        const selectedCategory = categorySelect.value;

        dishContainer.innerHTML = '';

        dishCounter.textContent = 'Aucun type';

        if (!selectedCategory || !dishes[selectedCategory]) {

            dishContainer.innerHTML = `
                <p class="text-sm text-slate-400">
                    Sélectionnez une catégorie.
                </p>
            `;

            return;
        }

        dishes[selectedCategory].forEach((dish) => {

            const label = document.createElement('label');

            label.className =
                'dish-option inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-slate-200 bg-white text-xs text-slate-600 cursor-pointer';

            const input = document.createElement('input');

            input.type = 'radio';
            input.name = 'dish_type';
            input.value = dish;
            input.required = true;
            input.className = 'text-amber-600 focus:ring-amber-500';

            input.addEventListener('change', function () {
                dishCounter.textContent = '1 type sélectionné';
            });

            const span = document.createElement('span');
            span.textContent = dish;

            label.appendChild(input);
            label.appendChild(span);

            dishContainer.appendChild(label);

        });

    }


    categorySelect.addEventListener('change', updateDishOptions);


    // AJOUTER UN PRODUIT
    entryForm.addEventListener('submit', function (event) {

        event.preventDefault();

        const selectedDish = document.querySelector('input[name="dish_type"]:checked');

        if (!selectedDish) {

            Swal.fire({
                icon: 'warning',
                title: 'Type manquant',
                text: 'Veuillez sélectionner un type de produit.'
            });

            return;
        }

        const product = {
            id: Date.now() + Math.random(),
            name: document.getElementById('name').value.trim(),
            price: Number(document.getElementById('price').value),
            area: document.getElementById('area').value,
            category: categorySelect.value,
            dish_type: selectedDish.value
        };


        if (
            !product.name ||
            !Number.isInteger(product.price) ||
            product.price < 0 ||
            !product.area ||
            !product.category
        ) {

            Swal.fire({
                icon: 'warning',
                title: 'Informations incorrectes',
                text: 'Veuillez vérifier toutes les informations du produit.'
            });

            return;
        }


        cart.push(product);

        saveCart();

        renderCart();


        // RÉINITIALISATION
        document.getElementById('name').value = '';
        document.getElementById('price').value = '';

        selectedDish.checked = false;

        dishCounter.textContent = 'Aucun type';

        document.getElementById('name').focus();


        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Produit ajouté au panier',
            showConfirmButton: false,
            timer: 1800,
            timerProgressBar: true
        });

    });


    // CELLULE TABLEAU
    function createCell(value, className = 'py-4 px-3 text-slate-600') {

        const td = document.createElement('td');

        td.className = className;

        td.textContent = value;

        return td;
    }


    // AFFICHAGE DU PANIER DESKTOP
    function renderDesktopCart() {

        cartItems.innerHTML = '';

        const total = cart.length;

        cartCount.textContent = total + (total > 1 ? ' produits' : ' produit');

        cartTotalCount.textContent = total;


        if (total === 0) {

            emptyCart.classList.remove('hidden');
            cartTableContainer.classList.add('hidden');
            cartFooter.classList.add('hidden');

            return;
        }


        emptyCart.classList.add('hidden');
        cartTableContainer.classList.remove('hidden');
        cartFooter.classList.remove('hidden');


        cart.forEach((product, index) => {

            const tr = document.createElement('tr');

            tr.className = 'cart-row border-b border-slate-100 hover:bg-slate-50';


            tr.appendChild(
                createCell(product.name, 'py-4 px-3 font-semibold text-slate-800 min-w-[130px]')
            );

            tr.appendChild(
                createCell('$' + Number(product.price).toFixed(2), 'py-4 px-3 font-semibold text-slate-800 whitespace-nowrap')
            );

            tr.appendChild(
                createCell(product.area === 'lounge' ? 'Lounge Bar' : 'Night Club')
            );

            tr.appendChild(
                createCell(product.category === 'drink' ? 'Drink' : 'Food')
            );

            tr.appendChild(
                createCell(product.dish_type, 'py-4 px-3 text-slate-600 min-w-[130px]')
            );


            const actionCell = document.createElement('td');

            actionCell.className = 'py-4 px-3 text-center';


            const removeButton = document.createElement('button');

            removeButton.type = 'button';

            removeButton.className =
                'remove-button inline-flex items-center justify-center w-9 h-9 rounded-lg bg-red-50 text-red-600 hover:bg-red-100';

            removeButton.innerHTML = '<i class="fa-solid fa-trash-can"></i>';

            removeButton.title = 'Retirer du panier';

            removeButton.addEventListener('click', function () {
                removeProduct(index);
            });


            actionCell.appendChild(removeButton);

            tr.appendChild(actionCell);

            cartItems.appendChild(tr);

        });

    }


    // AFFICHAGE DU PANIER MOBILE
    function renderMobileCart() {

        mobileCartList.innerHTML = '';

        mobileCartBadge.textContent = cart.length;

        mobileCartSummary.textContent =
            cart.length + (cart.length > 1 ? ' produits en attente' : ' produit en attente');


        if (cart.length === 0) {

            mobileCartList.innerHTML = `
                <p class="text-center text-sm text-slate-400 py-5">
                    Votre panier est vide.
                </p>
            `;

            return;
        }


        cart.forEach((product, index) => {

            const item = document.createElement('div');

            item.className =
                'flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-200';


            const details = document.createElement('div');

            details.className = 'min-w-0';


            const name = document.createElement('p');

            name.className = 'font-semibold text-sm text-slate-800 break-words';

            name.textContent = product.name;


            const info = document.createElement('p');

            info.className = 'text-xs text-slate-500 mt-1';

            info.textContent =
                '$' + Number(product.price).toFixed(2) +
                ' • ' + product.dish_type;


            details.appendChild(name);

            details.appendChild(info);


            const remove = document.createElement('button');

            remove.type = 'button';

            remove.className =
                'remove-button shrink-0 w-9 h-9 rounded-lg bg-red-50 text-red-600 hover:bg-red-100';

            remove.innerHTML = '<i class="fa-solid fa-trash-can"></i>';

            remove.title = 'Retirer du panier';


            remove.addEventListener('click', function () {
                removeProduct(index);
            });


            item.appendChild(details);

            item.appendChild(remove);

            mobileCartList.appendChild(item);

        });

    }


    // ACTUALISER LES DEUX AFFICHAGES
    function renderCart() {
        renderDesktopCart();
        renderMobileCart();
    }


    // OUVRIR / FERMER LE PANIER MOBILE
    mobileCartToggle.addEventListener('click', function () {

        mobileCartContent.classList.toggle('hidden');

        mobileCartChevron.classList.toggle('rotate-180');

    });


    // SUPPRIMER UN PRODUIT
    function removeProduct(index) {

        Swal.fire({
            icon: 'warning',
            title: 'Retirer ce produit ?',
            text: 'Ce produit sera supprimé du panier.',
            showCancelButton: true,
            confirmButtonText: 'Oui, retirer',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b'
        }).then((result) => {

            if (result.isConfirmed) {

                cart.splice(index, 1);

                saveCart();

                renderCart();

                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'Produit retiré',
                    showConfirmButton: false,
                    timer: 1500
                });

            }

        });

    }


    // VIDER LE PANIER
    clearButton.addEventListener('click', function () {

        Swal.fire({
            icon: 'warning',
            title: 'Vider le panier ?',
            text: 'Tous les produits en attente seront supprimés.',
            showCancelButton: true,
            confirmButtonText: 'Vider le panier',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b'
        }).then((result) => {

            if (result.isConfirmed) {

                cart = [];

                saveCart();

                renderCart();

                Swal.fire({
                    icon: 'success',
                    title: 'Panier vidé',
                    timer: 1500,
                    showConfirmButton: false
                });

            }

        });

    });


    // VALIDATION FINALE
    validateButton.addEventListener('click', function () {

        if (cart.length === 0) {

            Swal.fire({
                icon: 'warning',
                title: 'Panier vide',
                text: 'Ajoutez au moins un produit avant de valider.'
            });

            return;
        }


        Swal.fire({
            icon: 'question',
            title: 'Valider les produits ?',
            html: `
                <p>Vous êtes sur le point d'enregistrer</p>
                <p class="text-2xl font-bold text-amber-600 my-2">
                    ${cart.length} produit(s)
                </p>
                <p>dans la base de données.</p>
            `,
            showCancelButton: true,
            confirmButtonText: 'Oui, enregistrer',
            cancelButtonText: 'Continuer les ajouts',
            confirmButtonColor: '#d97706',
            cancelButtonColor: '#64748b'
        }).then((result) => {

            if (!result.isConfirmed) {
                return;
            }


            hiddenInputs.innerHTML = '';


            cart.forEach((product, index) => {

                ['name', 'price', 'area', 'category', 'dish_type'].forEach((key) => {

                    const input = document.createElement('input');

                    input.type = 'hidden';

                    input.name = `products[${index}][${key}]`;

                    input.value = product[key];

                    hiddenInputs.appendChild(input);

                });

            });


            validateButton.disabled = true;

            validateButton.innerHTML =
                '<i class="fa-solid fa-spinner fa-spin mr-2"></i> Enregistrement...';


            validationForm.submit();

        });

    });


    // APRÈS SUCCÈS LARAVEL
    @if(session('clear_cart'))

        localStorage.removeItem(CART_KEY);

        cart = [];

    @endif


    @if(session('success'))

        Swal.fire({
            icon: 'success',
            title: 'Enregistrement réussi !',
            text: @json(session('success')),
            confirmButtonText: 'Parfait',
            confirmButtonColor: '#d97706',
            timer: 4000,
            timerProgressBar: true
        });

    @endif


    // AFFICHAGE INITIAL
    renderCart();

    updateDishOptions();

});
</script>

@endpush
