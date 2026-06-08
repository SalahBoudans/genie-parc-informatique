@extends('layouts.app')

@section('content')
<div class="page-logo">
    <div class="">
        <img src="{{asset('assets/img/logo.jpg')}}" class="img-fluid logo" alt="logo">
    </div>
    <div class="page-content">
        <h1 dir="auto">Créer un compte</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name" class="form-label text-name">Nom et Prénom</label>
            <input id="name" type="name" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" autocomplete="name" autofocus>
            @error('name')
                <div class="alert alert-danger" role="alert">{{ $message }}</div>
            @enderror
            <label for="email" class="form-label text">Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" autocomplete="email" autofocus>
            @error('email')
                <div class="alert alert-danger" role="alert">{{ $message }}</div>
            @enderror
            <label for="password" class="form-label password">Mot de passe</label>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password">
            @error('password')
                <div class="alert alert-danger" role="alert">{{ $message }}</div>
            @enderror
            <label for="password-confirm" class="form-label password-confirm password">Confirmez le mot de passe</label>
            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password">
            @error('password-confirm')
                <div class="alert alert-danger" role="alert">{{ $message }}</div>
            @enderror
            <input type="submit" value="Se connecter" class="btn btn-primary btn-block">
        </form>
        <div class="text-center div">Avez-vous un compte?
            <a href="{{ route('login') }}" class="link">Se connecter</a>
        </div>
    </div>
</div>
@endsection