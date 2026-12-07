
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Administration HewaBora')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#fffbeb',
                            100: '#fef3c7',
                            400: '#fbbf24',
                            500: '#d99a18',
                            600: '#b77910',
                            700: '#925f0d'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f8fafc;
        }

        /* Apparition générale */
        .page-content {
            animation: pageAppear .55s ease both;
        }

        @keyframes pageAppear {
            from {
                opacity: 0;
                transform: translateY(12px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Menu latéral */
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 12px 14px;
            border-radius: 10px;
            color: #cbd5e1;
            font-size: 14px;
            font-weight: 500;
            transition: all .25s ease;
        }

        .sidebar-link i {
            width: 19px;
            text-align: center;
            font-size: 15px;
        }

        .sidebar-link:hover {
            background: rgba(255,255,255,.09);
            color: #fff;
            transform: translateX(4px);
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #d99a18, #b77910);
            color: #fff;
            box-shadow: 0 5px 14px rgba(183,121,16,.22);
        }

        /* Barre de séparation */
        .sidebar-section {
            color: #64748b;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            padding: 20px 14px 9px;
        }

        /* Bouton déconnexion */
        .logout-button {
            transition: all .25s ease;
        }

        .logout-button:hover {
            background: #fff1f2;
            color: #e11d48;
            transform: translateY(-1px);
        }

        /* Barre supérieure */
        .topbar {
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        /* Overlay mobile */
        .sidebar-overlay {
            transition: opacity .3s ease;
        }

        /* Barre de progression au chargement */
        #page-progress {
            position: fixed;
            top: 0;
            left: 0;
            width: 0;
            height: 3px;
            background: linear-gradient(90deg, #d99a18, #fbbf24);
            z-index: 100;
            animation: progressLoad .8s ease forwards;
        }

        @keyframes progressLoad {
            0% {
                width: 0;
            }
            45% {
                width: 65%;
            }
            100% {
                width: 100%;
                opacity: 0;
            }
        }

        /* Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #0f172a;
        }

        ::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 10px;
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

    @stack('styles')
</head>

<body class="min-h-screen text-slate-800">

    <!-- Barre de progression -->
    <div id="page-progress"></div>

    <!-- Overlay mobile -->
    <div id="sidebar-overlay"
         class="sidebar-overlay fixed inset-0 bg-slate-950/60 z-[70] hidden opacity-0 lg:hidden"
         onclick="closeSidebar()">
    </div>

    <div class="min-h-screen">

        <!-- MENU LATÉRAL -->
        <aside id="sidebar"
               class="fixed top-0 left-0 z-[80] h-screen w-72 bg-slate-950 text-white
                      flex flex-col -translate-x-full lg:translate-x-0
                      transition-transform duration-300 ease-in-out">

            <!-- Logo et nom -->
            <div class="h-24 flex items-center gap-3 px-6 border-b border-white/10 shrink-0">

                <div class="w-14 h-14 bg-white rounded-full flex items-center justify-center overflow-hidden shadow-lg">
                    <img src="{{ asset('img/Hewa_Bora_Logo.png') }}"
                         alt="Logo HewaBora"
                         class="w-full h-full object-contain rounded-full"
                         onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                    <span class="hidden w-full h-full items-center justify-center text-amber-600 font-bold text-xl">
                        HB
                    </span>
                </div>

                <div>
                    <h1 class="text-white font-bold text-lg tracking-wide">
                        HewaBora
                    </h1>
                    <p class="text-slate-400 text-xs tracking-wider">
                        LOUNGE & NIGHT
                    </p>
                </div>

                <!-- Fermeture mobile -->
                <button onclick="closeSidebar()"
                        class="lg:hidden ml-auto text-slate-400 hover:text-white text-xl">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto px-4 py-5">

                <p class="sidebar-section">Général</p>

                <a href="{{ route('dashboard.home') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.home') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i>
                    <span>Tâches de gestion</span>
                </a>

                <p class="sidebar-section">Espace Lounge</p>

                <a href="{{ route('dashboard.lounge.foods') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.lounge.foods') ? 'active' : '' }}">
                    <i class="fa-solid fa-utensils"></i>
                    <span>Foods Lounge</span>
                </a>

                <a href="{{ route('dashboard.lounge.drinks') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.lounge.drinks') ? 'active' : '' }}">
                    <i class="fa-solid fa-martini-glass"></i>
                    <span>Drinks Lounge</span>
                </a>

                <p class="sidebar-section">Espace Night</p>

                <a href="{{ route('dashboard.night.foods') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.night.foods') ? 'active' : '' }}">
                    <i class="fa-solid fa-burger"></i>
                    <span>Foods Night</span>
                </a>

                <a href="{{ route('dashboard.night.drinks') }}"
                   class="sidebar-link {{ request()->routeIs('dashboard.night.drinks') ? 'active' : '' }}">
                    <i class="fa-solid fa-wine-glass"></i>
                    <span>Drinks Night</span>
                </a>

                <a href="{{ route('dashboard.statistics') }}"
                    class="sidebar-link {{ request()->routeIs('dashboard.statistics') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i>
                    <span>Statistiques</span>
                </a>

                <p class="sidebar-section">Gestion</p>

                <a href="{{ url('/form') }}"
                   class="sidebar-link {{ request()->is('form') ? 'active' : '' }}">
                    <i class="fa-solid fa-circle-plus"></i>
                    <span>Ajouter un produit</span>
                </a>

            </nav>

            <!-- Bas du menu -->
            <div class="p-4 border-t border-white/10 shrink-0">

                <div class="flex items-center gap-3 px-3 py-3 rounded-xl bg-white/5">
                    <div class="w-10 h-10 rounded-full bg-amber-500/20 flex items-center justify-center text-amber-400">
                        <i class="fa-solid fa-user-shield"></i>
                    </div>

                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-white">
                            Administration
                        </p>
                        <p class="text-xs text-slate-400">
                            Espace sécurisé
                        </p>
                    </div>

                    <span class="ml-auto w-2 h-2 rounded-full bg-green-400"></span>
                </div>

            </div>
        </aside>

        <!-- CONTENU PRINCIPAL -->
        <div class="min-h-screen lg:ml-72 flex flex-col">

            <!-- BARRE SUPÉRIEURE -->
            <header class="topbar sticky top-0 z-50 bg-white/90 border-b border-slate-200">

                <div class="h-20 px-5 md:px-8 flex items-center justify-between">

                    <div class="flex items-center gap-4">

                        <!-- Menu mobile -->
                        <button onclick="openSidebar()"
                                class="lg:hidden w-10 h-10 flex items-center justify-center rounded-lg
                                       bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
                            <i class="fa-solid fa-bars text-lg"></i>
                        </button>

                        <div>
                            <p class="text-xs text-slate-400 font-medium mb-1">
                                HewaBora / Administration
                            </p>

                            <h2 class="text-lg md:text-xl font-bold text-slate-800">
                                @yield('page-heading', 'Tableau de bord')
                            </h2>
                        </div>

                    </div>

                    <div class="flex items-center gap-3">

                        <!-- Statut -->
                        <div class="hidden sm:flex items-center gap-2 px-3 py-2 rounded-full bg-green-50 border border-green-100">
                            <span class="w-2 h-2 rounded-full bg-green-500"></span>
                            <span class="text-xs font-semibold text-green-700">
                                Système actif
                            </span>
                        </div>

                        <!-- Déconnexion -->
                        <form action="{{ route('dashboard.logout') }}" method="POST">
                            @csrf

                            <button type="submit"
                                    onclick="return confirm('Voulez-vous vraiment vous déconnecter ?')"
                                    class="logout-button flex items-center gap-2 px-3 md:px-4 py-2.5
                                           rounded-lg border border-slate-200 text-slate-600
                                           text-sm font-semibold">
                                <i class="fa-solid fa-right-from-bracket"></i>
                                <span class="hidden sm:inline">Déconnexion</span>
                            </button>
                        </form>

                    </div>
                </div>
            </header>

            <!-- ZONE DE CONTENU -->
            <main class="flex-1 p-5 md:p-8">

                <div class="page-content">

                    @yield('content')

                </div>

            </main>

            <!-- PIED DE PAGE -->
            <footer class="px-5 md:px-8 py-5 border-t border-slate-200 bg-white">

                <div class="flex flex-col sm:flex-row items-center justify-between gap-2">

                    <p class="text-xs text-slate-400">
                        © {{ date('Y') }} HewaBora Lounge & Night
                    </p>

                    <p class="text-xs text-slate-400">
                        Espace d'administration
                    </p>

                </div>

            </footer>

        </div>
    </div>

    <!-- Scripts -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');

            overlay.classList.remove('hidden');

            setTimeout(() => {
                overlay.classList.remove('opacity-0');
            }, 10);

            document.body.classList.add('overflow-hidden');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('opacity-0');

            document.body.classList.remove('overflow-hidden');

            setTimeout(() => {
                overlay.classList.add('hidden');
            }, 300);
        }

        // Fermer le menu avec la touche Échap
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeSidebar();
            }
        });

        // Fermer automatiquement le menu lors du passage en grand écran
        window.addEventListener('resize', function() {
            if (window.innerWidth >= 1024) {
                closeSidebar();
            }
        });
    </script>

    @stack('scripts')

@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Modification réussie !',
                text: @json(session('success')),
                confirmButtonText: 'Parfait',
                confirmButtonColor: '#d97706'
            });
        });
    </script>
@endif

</body>
</html>
