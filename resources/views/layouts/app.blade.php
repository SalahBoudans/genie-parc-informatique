<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- font awesome  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Box Icons  -->
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <!-- Styles  -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="{{asset('assets/img/kxp_fav.png')}}" type="image/x-icon">
    <link rel="stylesheet" href="{{asset('assets/css/style2.css')}}">

    <title>{{ config('app.name', 'Laravel') }}</title>
</head>
<body>
    <div class="main-wrapper login-body">
        <div class="login-wrapper">
            <div class="container">
                <div class="loginbox">
                    <div class="login-left">
                        <div class="welcome">
                            
                            <div class="inner">
                                <h1 dir="auto" class="header-title">Bienvenue sur votre compte</h1>
                                <p dir="auto" class="header-content">Cette plateforme est destinée à la gestion des équipements informatiques des établissements d'enseignement dans le cadre du projet GINI</p>
                            </div>
                        </div>
                        
                    </div>
                    <div class="login-right">
                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
<script src="{{asset('assets/js/main.js')}}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta3/dist/js/bootstrap.bundle.min.js"></script>

</html>