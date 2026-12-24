@extends('layouts.app')
@section('title', 'Resumen')
@section('content')
<div class="page-head">
    <div><div class="eyebrow">PANORAMA DEL HOGAR</div><h1>Resumen familiar</h1><p class="sub">{{ $home->name }} · Tus finanzas de un vistazo.</p></div>
    <a class="btn primary" href="{{ route('movements.create') }}"><x-icon name="plus" :size="18"/> Nuevo movimiento</a>
</div>
<form class="month-filter" method="GET" action="{{ route('dashboard') }}">
    <label for="month"><x-icon name="calendar" :size="17"/> Mes de consulta</label>
    <input id="month" type="month" name="month" value="{{ $month }}" required>
    <button class="btn subtle" type="submit">Consultar</button>
</form>
@php use App\Http\Controllers\Money; @endphp
<div class="metrics">
    @foreach([
        ['label'=>'Ingresos', 'value'=>$data['income'], 'icon'=>'down', 'class'=>'income', 'note'=>'Entradas del mes'],
        ['label'=>'Gastos', 'value'=>$data['spent'], 'icon'=>'up', 'class'=>'expense', 'note'=>'Salidas del mes'],
        ['label'=>'Balance', 'value'=>$data['balance'], 'icon'=>'wallet', 'class'=>'balance', 'note'=>'Ingresos menos gastos']
    ] as $metric)
    <article class="metric {{ $metric['class'] }}">
        <div class="metric-top"><span>{{ $metric['label'] }}</span><span class="metric-icon"><x-icon :name="$metric['icon']"/></span></div>
        <strong>{{ Money::display($metric['value']) }}</strong><small>{{ $metric['note'] }}</small>
    </article>
    @endforeach
</div>
<div class="analytics">
    <section class="panel">
        <div class="panel-head"><div><div class="eyebrow">EVOLUCIÓN</div><h2>Gastos por semana</h2></div><span class="unit">USD</span></div>
        @php $maxWeek = max(1, collect($data['weeks'])->max('amount')); @endphp
        <div class="chart" aria-label="Gastos agrupados por días del mes">
            @foreach($data['weeks'] as $week)
            <div class="chart-col"><span class="chart-value">{{ Money::display($week['amount']) }}</span><div class="chart-track"><div class="chart-bar" style="height:{{ $week['amount'] / $maxWeek * 100 }}%"></div></div><span class="chart-label">{{ $week['label'] }}</span></div>
            @endforeach
        </div>
        <p class="caption">Cada columna agrupa hasta siete días del mes.</p>
    </section>
    <section class="panel">
        <div class="panel-head"><div><div class="eyebrow">DISTRIBUCIÓN</div><h2>Por categoría</h2></div></div>
        @forelse($data['categories'] as $category => $amount)
            <div class="category-row"><div><span>{{ $category }}</span><strong>{{ Money::display($amount) }}</strong></div><div class="progress"><i style="width:{{ $data['spent'] ? $amount / $data['spent'] * 100 : 0 }}%"></i></div></div>
        @empty
            <div class="empty">Aún no hay gastos para este mes.</div>
        @endforelse
    </section>
</div>
<section class="panel budget-panel">
    <div><div class="eyebrow">PRESUPUESTO</div><h2>{{ $data['budget'] === null ? 'Define el límite mensual' : Money::display($data['budget']).' disponibles al inicio' }}</h2>
        @if($data['budget'] !== null)<p class="sub">{{ Money::display($data['budget'] - $data['spent']) }} de saldo del presupuesto.</p>@endif
    </div>
    <form class="inline-form" method="POST" action="{{ route('household.budget') }}">@csrf
        <input type="hidden" name="month" value="{{ $month }}">
        <label class="sr-only" for="budget">Presupuesto en USD</label>
        <input id="budget" name="amount" type="number" min="0" max="99999999" step="0.01" placeholder="Monto USD" value="{{ old('amount') }}" required>
        <button class="btn subtle">Guardar</button>
    </form>
</section>
<section class="panel">
    <div class="panel-head"><div><div class="eyebrow">ACTIVIDAD</div><h2>Últimos movimientos</h2></div><a class="text-link" href="{{ route('movements', ['month'=>$month]) }}">Ver todos →</a></div>
    @include('partials.movement-table', ['movements'=>$data['movements']->take(6)])
</section>
@endsection
