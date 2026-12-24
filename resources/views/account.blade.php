@extends('layouts.app')
@section('title', $register ? 'Crear cuenta' : 'Entrar')
@section('content')
<div class="auth-wrap">
    <a class="auth-brand" href="{{ route('login') }}"><img src="/mark.svg" width="42" height="42" alt=""> CasaCuenta</a>
    <div class="auth-card">
        <div class="eyebrow">FINANZAS DEL HOGAR</div>
        <h1>{{ $register ? 'Crea tu cuenta' : 'Bienvenido de nuevo' }}</h1>
        <p class="sub">{{ $register ? 'Empieza a organizar las finanzas de tu hogar.' : 'Entra para consultar los movimientos de tu hogar.' }}</p>
        <form method="POST" action="{{ $register ? route('register.store') : route('login.store') }}" class="auth-form">@csrf
            @if($register)
            <div class="field"><label for="name">Nombre</label><input id="name" name="name" value="{{ old('name') }}" maxlength="80" autocomplete="name" required></div>
            <div class="field"><label for="household">Nombre del hogar</label><input id="household" name="household" value="{{ old('household') }}" maxlength="80" placeholder="Ej. Hogar Rubio" required></div>
            @endif
            <div class="field"><label for="email">Correo electrónico</label><input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required></div>
            <div class="field"><label for="password">Contraseña</label><input id="password" type="password" name="password" autocomplete="{{ $register ? 'new-password' : 'current-password' }}" @if($register) minlength="8" @endif required></div>
            @if($register)<div class="field"><label for="password_confirmation">Repite la contraseña</label><input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" required></div>@endif
            <button class="btn primary">{{ $register ? 'Crear cuenta' : 'Entrar' }}</button>
        </form>
        <p class="auth-switch">{{ $register ? '¿Ya tienes cuenta?' : '¿Aún no tienes cuenta?' }} <a href="{{ $register ? route('login') : route('register') }}">{{ $register ? 'Entrar' : 'Crear cuenta' }}</a></p>
    </div>
</div>
@endsection
