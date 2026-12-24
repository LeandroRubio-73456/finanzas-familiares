@php use App\Http\Controllers\Money; @endphp
<div class="table-scroll">
<table>
    <thead><tr><th>Descripción</th><th>Fecha</th><th>Integrante</th><th>Tipo</th><th class="right">Monto</th><th><span class="sr-only">Acciones</span></th></tr></thead>
    <tbody>
    @forelse($movements as $item)
    <tr>
        <td><strong>{{ $item->description }}</strong><small class="table-sub">{{ $item->category }}</small></td>
        <td>{{ $item->occurred_on->format('d/m/Y') }}</td>
        <td>{{ $item->member->name }}</td>
        <td><span class="tag {{ $item->type }}">{{ $item->type === 'income' ? 'Ingreso' : 'Gasto' }}</span></td>
        <td class="right amount">{{ $item->type === 'income' ? '+' : '−' }}{{ Money::display($item->amount_cents) }}</td>
        <td><div class="table-actions"><a class="icon-btn" aria-label="Editar {{ $item->description }}" href="{{ route('movements.edit', $item->id) }}"><x-icon name="edit" :size="17"/></a>
            <form method="POST" action="{{ route('movements.destroy', $item->id) }}" onsubmit="return confirm('¿Eliminar este movimiento?')">@csrf @method('DELETE')<button class="icon-btn" aria-label="Eliminar {{ $item->description }}"><x-icon name="trash" :size="17"/></button></form></div></td>
    </tr>
    @empty
    <tr><td colspan="6" class="empty">No hay movimientos en este período.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
