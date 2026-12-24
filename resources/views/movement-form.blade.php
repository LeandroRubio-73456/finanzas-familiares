@extends('layouts.app')
@section('title', $movement ? 'Editar movimiento' : 'Nuevo movimiento')
@section('content')
@php use App\Http\Controllers\Money; use App\Models\Movement; @endphp
<div class="page-head"><div><div class="eyebrow">REGISTRO DEL HOGAR</div><h1>{{ $movement ? 'Editar movimiento' : 'Nuevo movimiento' }}</h1><p class="sub">{{ $home->name }}</p></div></div>
<section class="panel form-panel">
<form method="POST" action="{{ $movement ? route('movements.update', $movement->id) : route('movements.store') }}">
    @csrf
    @if($movement) @method('PUT') @endif
    <div class="form-grid">
        <div class="field"><label for="type">Tipo</label><select id="type" name="type" required><option value="expense" @selected(old('type', $movement?->type ?? 'expense') === 'expense')>Gasto</option><option value="income" @selected(old('type', $movement?->type) === 'income')>Ingreso</option></select></div>
        <div class="field"><label for="amount">Monto en USD</label><input id="amount" name="amount" type="number" min="0.01" max="99999999" step="0.01" value="{{ old('amount', $movement ? Money::input($movement->amount_cents) : '') }}" required></div>
        <div class="field"><label for="occurred_on">Fecha</label><input id="occurred_on" type="date" name="occurred_on" value="{{ old('occurred_on', $movement?->occurred_on?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required></div>
        <div class="field"><label for="category">Categoría</label><select id="category" name="category">@foreach(Movement::CATEGORIES as $category)<option @selected(old('category', $movement?->category) === $category)>{{ $category }}</option>@endforeach</select></div>
        <div class="field"><label for="user_id">Integrante</label><select id="user_id" name="user_id">@foreach($members as $member)<option value="{{ $member->id }}" @selected(old('user_id', $movement?->user_id ?? auth()->id()) == $member->id)>{{ $member->name }}</option>@endforeach</select></div>
        <div class="field full"><label for="description">Descripción</label><input id="description" name="description" maxlength="120" value="{{ old('description', $movement?->description) }}" placeholder="Ej. Compra del mercado" required></div>
    </div>
    <div class="form-actions"><button class="btn primary">Guardar movimiento</button><a class="btn subtle" href="{{ route('movements') }}">Cancelar</a></div>
</form>
</section>
@endsection
