<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
    <!-- font awesome  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Box Icons  -->
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <!-- Styles  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset('assets/img/kxp_fav.png')}}" type="image/x-icon">
    <link rel="stylesheet" href="{{asset('assets/css/style.css')}}">
</head>

<body>
    <div class="sidebar close">
        <!-- ========== Logo ============  -->
        <a href="{{route('dashboard')}}" class="logo-box">
            <i class='bx bxl-xing'></i>
            <div class="logo-name"><img src="{{asset('assets/img/logo.jpg')}}" alt="logo"></div>
        </a>

        <!-- ========== List ============  -->
        <ul class="sidebar-list" style="padding-bottom: 0">
            <!-- -------- Non Dropdown List Item ------- -->
            <li>
                <div class="title">
                    <a href="{{route('dashboard')}}" class="link {{ Route::is('dashboard') ? 'active' : '' }}">
                        <i class="fa-solid fa-house"></i>
                        <span class="name">Dashboard</span>
                    </a>
                    <!-- <i class='bx bxs-chevron-down'></i> -->
                </div>
                <div class="submenu">
                    <a href="{{route('dashboard')}}" class="link {{ Route::is('dashboard') ? 'active' : '' }} submenu-title">Dashboard</a>

                    <!-- submenu links here  -->
                </div>
            </li>

            <!-- -------- Dropdown List Item ------- -->
            <li class="dropdown">
                <div class="title">
                    <a href="{{route('etablissement.index')}}" class="link">
                        <i class="fa fa-school"></i>
                    </a>
                    <span class="name">Etablissement</span>
                    <i class='bx bxs-chevron-down'></i>
                </div>
                <div class="submenu">
                    <a href="{{route('etablissement.index')}}" class="link {{ Route::is('etablissement.index') ? 'active' : '' }}">Liste des Etablissement</a>
                    @if (Auth::user()->role == 'admin')
                        <a href="{{route('etablissement.create')}}" class="link {{ Route::is('etablissement.create') ? 'active' : '' }}" >Ajouter-Etablissement</a>
                    @endif
                </div>
            </li>

            <!-- -------- Dropdown List Item ------- -->
            <li class="dropdown">
                <div class="title">
                    <a href="{{route('materiel.index')}}" class="link">
                        <i class='bx bx-book-alt'></i>
                    </a>
                    <span class="name">Materiels</span>
                    <i class='bx bxs-chevron-down'></i>
                </div>
                <div class="submenu">
                    <a href="{{route('materiel.index')}}" class="link {{ Route::is('materiel.index') ? 'active' : '' }}">liste des Materiels</a>
                    @if (Auth::user()->role == 'admin')
                        <a href="{{route('materiel.create')}}" class="link {{ Route::is('materiel.create') ? 'active' : '' }}">Ajouter-Materiel</a>
                    @endif
                </div>
            </li>

            <!-- -------- Non Dropdown List Item ------- -->
            <li class="dropdown">
                <div class="title">
                    <a href="{{route('internet.index')}}" class="link">
                        <i class="fa fa-wifi"></i>
                    </a>
                    <span class="name">Internet</span>
                    <i class='bx bxs-chevron-down'></i>
                </div>
                <div class="submenu">
                    <a href="{{route('internet.index')}}" class="link {{ Route::is('internet.index') ? 'active' : '' }}">liste des internet</a>
                    @if (Auth::user()->role == 'admin')
                        <a href="{{route('internet.create')}}" class="link {{ Route::is('internet.create') ? 'active' : '' }}">Ajouter-Internet</a>
                    @endif
                    
                </div>
            </li>
            <!-- -------- Non Dropdown List Item ------- -->
            @if (Auth::user()->role == 'admin')
                <li>
                    <div class="title">
                        <a href="{{ route('users.index') }}" class="link">
                            <i class="fa fa-users"></i>
                            <span class="name">utilisateurs</span>
                        </a>
                        <!-- <i class='bx bxs-chevron-down'></i> -->
                    </div>
                    <div class="submenu">
                        <a href="{{ route('users.index') }}" class="link submenu-title">utilisateurs</a>
                        <!-- submenu links here  -->
                    </div>
                </li>
            @endif
            <!-- -------- Dropdown List Item ------- -->
            {{-- <li class="dropdown">
                <div class="title">
                    <a href="#" class="link">
                        <i class='bx bx-extension'></i>
                        <span class="name">Plugins</span>
                    </a>
                    <i class='bx bxs-chevron-down'></i>
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">Plugins</a>
                    <a href="#" class="link">UI Face</a>
                    <a href="#" class="link">Pigments</a>
                    <a href="#" class="link">Box Icons</a>
                </div>
            </li>

            <!-- -------- Non Dropdown List Item ------- -->
            <li>
                <div class="title">
                    <a href="#" class="link">
                        <i class='bx bx-compass'></i>
                        <span class="name">Explore</span>
                    </a>
                    <!-- <i class='bx bxs-chevron-down'></i> -->
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">Explore</a>
                    <!-- submenu links here  -->
                </div>
            </li>

            <!-- -------- Non Dropdown List Item ------- -->
            <li>
                <div class="title">
                    <a href="#" class="link">
                        <i class='bx bx-history'></i>
                        <span class="name">History</span>
                    </a>
                    <!-- <i class='bx bxs-chevron-down'></i> -->
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">History</a>
                    <!-- submenu links here  -->
                </div>
            </li>
--}}
            <!-- -------- Non Dropdown List Item ------- -->
            <!--<li>
                <div class="title">
                    <a href="#" class="link">
                        <i class='bx bx-cog'></i>
                        <span class="name">Settings</span>
                    </a>
                    <i class='bx bxs-chevron-down'></i> 
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title">Settings</a>
                    submenu links here  
                </div>
            </li>-->             
            <!-- -------- Non Dropdown List Item ------- -->
            <li>
                <div class="title">
                    <a href="#" class="link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span class="name">Se déconnecter</span>
                    </a>
                    <!-- <i class='bx bxs-chevron-down'></i> -->
                </div>
                <div class="submenu">
                    <a href="#" class="link submenu-title" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Se déconnecter</a>
                    <!-- submenu links here  -->
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li>             
        </ul>
    </div>

    <!-- ============= Home Section =============== -->
    <section class="home">
        <div class="toggle-sidebar">
            <i class='bx bx-menu'></i>
            <div class="text">changer</div>
        </div>
        <div class="content">
            <!-- Add Your Content -->
            @yield('content')
        </div>
    </section>

    <!-- Link JS -->
    <script src="{{asset('assets/js/main.js')}}"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>