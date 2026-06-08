@extends('layouts.app')

@section('content')
<div class="page-logo">
    <div class="">
        <img src="{{asset('assets/img/logo.jpg')}}" class="img-fluid logo" alt="logo">
    </div>
    <div class="page-content">
        <h1>Connexion</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf    
            <label for="email" class="form-label text">Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" autocomplete="email" autofocus>
            @error('email')
                <div class="alert alert-danger" role="alert">{{ $message }}</div>
            @enderror
            <label for="password" class="form-label password">Mot de passe</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="current-password">
            @error('password')
                <div class="alert alert-danger" role="alert">{{ $message }}</div>
            @enderror
            <input type="submit" value="Se connecter" class="btn btn-primary btn-block">
        </form>
        <div class="text-center forgotpass">
            <a href="{{ route('password.request') }}">Mot de passe oublié ?</a>
        </div>
        <div class="text-center dont-have">Vous n'avez pas de compte ?
            <a href="{{ route('register') }}" class="link">inscription</a>
        </div>
    </div>
</div>
@endsection