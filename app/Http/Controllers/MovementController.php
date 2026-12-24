<?php

namespace App\Http\Controllers;

use App\Models\Movement;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MovementController extends Controller
{
    public function index(Request $request, HouseholdController $households)
    {
        $request->validate(['month' => ['nullable', 'date_format:Y-m'], 'type' => ['nullable', Rule::in(['income', 'expense'])]]);
        $home = $households->current($request);
        $month = $request->query('month') ?: now()->format('Y-m');
        $type = $request->query('type');
        $start = CarbonImmutable::createFromFormat('!Y-m', $month);
        $movements = $home->movements()->with('member')->whereBetween('occurred_on', [$start->toDateString(), $start->endOfMonth()->toDateString()])
            ->when($type, fn ($q) => $q->where('type', $type))
            ->orderByDesc('occurred_on')->orderByDesc('id')->paginate(20)->withQueryString();

        return view('movements', compact('home', 'month', 'type', 'movements'));
    }

    public function create(Request $request, HouseholdController $households)
    {
        $home = $households->current($request);
        $movement = null;
        $members = $home->members()->orderBy('name')->get();

        return view('movement-form', compact('home', 'movement', 'members'));
    }

    public function store(Request $request, HouseholdController $households)
    {
        $home = $households->current($request);
        $data = $this->data($request, $home->members()->pluck('users.id')->all());
        $home->movements()->create($data);

        return redirect()->route('dashboard', ['month' => substr($data['occurred_on'], 0, 7)])->with('status', 'Movimiento registrado.');
    }

    public function edit(Request $request, int $movement, HouseholdController $households)
    {
        $home = $households->current($request);
        $movement = $home->movements()->findOrFail($movement);
        $members = $home->members()->orderBy('name')->get();

        return view('movement-form', compact('home', 'movement', 'members'));
    }

    public function update(Request $request, int $movement, HouseholdController $households)
    {
        $home = $households->current($request);
        $movement = $home->movements()->findOrFail($movement);
        $data = $this->data($request, $home->members()->pluck('users.id')->all());
        $movement->update($data);

        return redirect()->route('movements', ['month' => substr($data['occurred_on'], 0, 7)])->with('status', 'Movimiento actualizado.');
    }

    public function destroy(Request $request, int $movement, HouseholdController $households)
    {
        $home = $households->current($request);
        $home->movements()->findOrFail($movement)->delete();

        return redirect()->back()->with('status', 'Movimiento eliminado.');
    }

    private function data(Request $request, array $members): array
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => ['required', Rule::in(Movement::CATEGORIES)],
            'description' => ['required', 'string', 'max:120'],
            'amount' => ['required', 'regex:/^\d{1,8}(\.\d{1,2})?$/'],
            'occurred_on' => ['required', 'date_format:Y-m-d'],
            'user_id' => ['required', 'integer', Rule::in($members)],
        ]);
        $data['amount_cents'] = Money::cents($data['amount']);
        if ($data['amount_cents'] < 1) {
            throw \Illuminate\Validation\ValidationException::withMessages(['amount' => 'El monto debe ser mayor que cero.']);
        }
        unset($data['amount']);

        return $data;
    }
}
