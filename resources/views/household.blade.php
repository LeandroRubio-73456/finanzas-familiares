@extends('layouts.app')
@section('title', 'Mi hogar')
@section('content')
<div class="page-head"><div><div class="eyebrow">ESPACIO FAMILIAR</div><h1>Mi hogar</h1><p class="sub">Administra los hogares en los que participas.</p></div></div>
<section class="panel"><div class="panel-head"><div><div class="eyebrow">HOGAR ACTUAL</div><h2>{{ $home->name }}</h2></div></div>
    <div class="member-list">
    @foreach($home->members()->orderBy('name')->get() as $member)
        <div class="member-item"><span class="avatar">{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</span><div><strong>{{ $member->name }}</strong><small>{{ $member->id === $home->owner_id ? 'Responsable del hogar' : 'Integrante' }}</small></div></div>
    @endforeach
    </div>
    @if($home->owner_id === auth()->id())
    <form class="inline-form filters" method="POST" action="{{ route('household.member') }}">@csrf
        <div class="field"><label for="email">Correo de un integrante registrado</label><input id="email" name="email" type="email" required placeholder="correo@ejemplo.com"></div>
        <button class="btn primary">Agregar integrante</button>
    </form>
    @endif
</section>
<section class="panel"><h2>Cambiar de hogar</h2>
    <div class="member-list">@foreach($homes as $item)
    <div class="home-item"><strong>{{ $item->name }}</strong>
        @if($item->id === $home->id)<span class="tag income">Actual</span>
        @else<form method="POST" action="{{ route('household.select', $item->id) }}">@csrf<button class="btn subtle">Seleccionar</button></form>@endif
    </div>@endforeach</div>
    <form class="inline-form filters" method="POST" action="{{ route('household.store') }}">@csrf
        <div class="field"><label for="name">Nombre del nuevo hogar</label><input id="name" name="name" maxlength="80" required></div>
        <button class="btn subtle">Crear hogar</button>
    </form>
</section>
@endsection
