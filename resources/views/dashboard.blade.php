@extends('layouts.app')
@section('title', 'Resumen')
@section('content')
@php
    use App\Http\Controllers\Money;
    $palette = ['#f5c542', '#252525', '#77736c', '#d49417', '#a8a49d', '#59554e', '#e4ddcf', '#a36d0d', '#c5c2bb'];
    $segments = [];
    $categoryRows = [];
    $position = 0;
    foreach ($data['categories'] as $category => $amount) {
        $percent = $data['spent'] ? $amount / $data['spent'] * 100 : 0;
        $color = $palette[count($categoryRows) % count($palette)];
        $segments[] = $color.' '.$position.'% '.($position + $percent).'%';
        $categoryRows[] = compact('category', 'amount', 'percent', 'color');
        $position += $percent;
    }
    $ring = $segments ? 'conic-gradient('.implode(', ', $segments).')' : '#eae8e2';
    $maxWeek = max(1, collect($data['weeks'])->max('amount'));
@endphp
<div class="page-head dashboard-head">
    <div><div class="eyebrow"><span class="eyebrow-line"></span> {{ $home->name }}</div><h1>Resumen familiar</h1><p class="sub">Tu actividad financiera del mes, en un vistazo.</p></div>
    <a class="btn primary" href="{{ route('movements.create') }}"><x-icon name="plus" :size="19"/> Nuevo movimiento</a>
</div>
<div class="section-heading">
    <div class="section-kicker"><span class="section-index">01</span><span>Panorama mensual</span></div>
    <form class="month-filter" method="GET" action="{{ route('dashboard') }}">
        <label class="sr-only" for="month">Mes de consulta</label>
        <x-icon name="calendar" :size="18"/>
        <input id="month" type="month" name="month" value="{{ $month }}" required>
        <button class="filter-submit" type="submit">Ver</button>
    </form>
</div>
<div class="metrics">
    <article class="metric balance">
        <svg class="balance-art" viewBox="0 0 250 190" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            @for($i = 0; $i < 9; $i++)
                <ellipse cx="237" cy="105" rx="{{ 40 + $i * 12 }}" ry="{{ 22 + $i * 8 }}" transform="rotate(-37 237 105)" fill="none" stroke="currentColor" stroke-width="1.2"/>
            @endfor
        </svg>
        <div class="metric-top"><span>Balance del mes</span><span class="metric-icon"><x-icon name="wallet" :size="19"/></span></div>
        <strong>{{ Money::display($data['balance']) }}</strong>
        <small>Ingresos menos gastos</small>
    </article>
    @foreach([
        ['label'=>'Ingresos', 'value'=>$data['income'], 'icon'=>'down', 'class'=>'income', 'note'=>'Entradas del mes'],
        ['label'=>'Gastos', 'value'=>$data['spent'], 'icon'=>'up', 'class'=>'expense', 'note'=>'Salidas del mes']
    ] as $metric)
    <article class="metric {{ $metric['class'] }}">
        <div class="metric-top"><span>{{ $metric['label'] }}</span><span class="metric-icon"><x-icon :name="$metric['icon']" :size="19"/></span></div>
        <strong>{{ Money::display($metric['value']) }}</strong><small>{{ $metric['note'] }}</small>
    </article>
    @endforeach
</div>
<div class="analytics">
    <section class="panel chart-panel">
        <div class="panel-head"><div><div class="eyebrow">EVOLUCIÓN</div><h2>Gastos por semana</h2></div><span class="unit">USD</span></div>
        <div class="chart" aria-label="Gastos agrupados por intervalos de siete días">
            @foreach($data['weeks'] as $week)
            <div class="chart-col">
                <span class="chart-value">{{ Money::display($week['amount']) }}</span>
                <div class="chart-track"><div class="chart-bar" style="height:{{ $week['amount'] / $maxWeek * 100 }}%"></div></div>
                <span class="chart-label">{{ $week['label'] }}</span>
            </div>
            @endforeach
        </div>
        <p class="caption">Intervalos de hasta siete días del mes.</p>
    </section>
    <section class="panel distribution">
        <div class="panel-head"><div><div class="eyebrow">DISTRIBUCIÓN</div><h2>Gastos por categoría</h2></div></div>
        @if(count($categoryRows))
        <div class="distribution-body">
            <div class="donut" style="background:{{ $ring }}" role="img" aria-label="Distribución de gastos por categoría">
                <div class="donut-center"><small>Total</small><strong>{{ Money::display($data['spent']) }}</strong></div>
            </div>
            <div class="legend">
            @foreach($categoryRows as $row)
                <div class="legend-row"><span class="legend-dot" style="background:{{ $row['color'] }}"></span><span class="legend-name">{{ $row['category'] }}</span><strong>{{ number_format($row['percent'], 0) }}%</strong></div>
            @endforeach
            </div>
        </div>
        @else
        <div class="empty">Aún no hay gastos para este mes.</div>
        @endif
    </section>
</div>
<section class="panel budget-panel">
    <div><div class="eyebrow">PRESUPUESTO</div><h2>{{ $data['budget'] === null ? 'Define el límite mensual' : Money::display($data['budget']).' de presupuesto' }}</h2>
        @if($data['budget'] !== null)<p class="sub">{{ Money::display($data['budget'] - $data['spent']) }} de saldo del presupuesto.</p>@endif
    </div>
    <form class="inline-form" method="POST" action="{{ route('household.budget') }}">@csrf
        <input type="hidden" name="month" value="{{ $month }}">
        <label class="sr-only" for="budget">Presupuesto en USD</label>
        <input id="budget" name="amount" type="number" min="0" max="99999999" step="0.01" placeholder="Monto USD" value="{{ old('amount') }}" required>
        <button class="btn subtle">Guardar</button>
    </form>
</section>
<section class="panel activity-panel">
    <div class="panel-head"><div><div class="eyebrow">ACTIVIDAD</div><h2>Últimos movimientos</h2></div><a class="text-link" href="{{ route('movements', ['month'=>$month]) }}">Ver todos <span aria-hidden="true">→</span></a></div>
    @include('partials.movement-table', ['movements'=>$data['movements']->take(6)])
</section>
@endsection
