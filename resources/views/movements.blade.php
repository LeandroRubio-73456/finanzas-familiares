@extends('layouts.app')
@section('title', 'Movimientos')
@section('content')
<div class="page-head"><div><div class="eyebrow">REGISTRO DEL HOGAR</div><h1>Movimientos</h1><p class="sub">{{ $home->name }} · Ingresos y gastos registrados.</p></div><a class="btn primary" href="{{ route('movements.create') }}"><x-icon name="plus" :size="18"/> Nuevo movimiento</a></div>
<section class="panel">
    <form class="inline-form filters" method="GET" action="{{ route('movements') }}">
        <div class="field"><label for="month">Mes</label><input id="month" type="month" name="month" value="{{ $month }}" required></div>
        <div class="field"><label for="type">Tipo</label><select id="type" name="type"><option value="">Todos</option><option value="income" @selected($type === 'income')>Ingresos</option><option value="expense" @selected($type === 'expense')>Gastos</option></select></div>
        <button class="btn subtle">Filtrar</button>
    </form>
    @include('partials.movement-table')
    <div class="pagination">
        @if($movements->previousPageUrl())<a class="btn subtle" href="{{ $movements->previousPageUrl() }}">Anterior</a>@endif
        <span>Página {{ $movements->currentPage() }} de {{ $movements->lastPage() }}</span>
        @if($movements->nextPageUrl())<a class="btn subtle" href="{{ $movements->nextPageUrl() }}">Siguiente</a>@endif
    </div>
</section>
@endsection
