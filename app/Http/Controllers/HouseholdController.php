<?php

namespace App\Http\Controllers;

use App\Models\Household;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HouseholdController extends Controller
{
    public function current(Request $request): Household
    {
        $homes = Household::whereHas('members', fn ($q) => $q->where('users.id', Auth::id()));
        $selected = (clone $homes)->whereKey($request->session()->get('household_id'))->first();
        $home = $selected ?? $homes->orderBy('id')->firstOrFail();
        $request->session()->put('household_id', $home->id);

        return $home;
    }

    public function index(Request $request)
    {
        $home = $this->current($request);
        $homes = Auth::user()->households()->orderBy('name')->get();

        return view('household', compact('home', 'homes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:80']]);
        $home = DB::transaction(function () use ($data) {
            $home = Auth::user()->ownedHouseholds()->create($data);
            $home->members()->attach(Auth::id());

            return $home;
        });
        $request->session()->put('household_id', $home->id);

        return redirect()->route('household')->with('status', 'Hogar creado.');
    }

    public function select(Request $request, int $household)
    {
        $home = Auth::user()->households()->whereKey($household)->firstOrFail();
        $request->session()->put('household_id', $home->id);

        return redirect()->route('dashboard');
    }

    public function addMember(Request $request)
    {
        $home = $this->current($request);
        abort_unless($home->owner_id === Auth::id(), 403);
        $data = $request->validate(['email' => ['required', 'email']]);
        $user = User::where('email', $data['email'])->first();
        if (! $user) {
            throw ValidationException::withMessages(['email' => 'La persona debe crear una cuenta primero.']);
        }
        $home->members()->syncWithoutDetaching([$user->id]);

        return redirect()->route('household')->with('status', 'Integrante agregado al hogar.');
    }

    public function budget(Request $request)
    {
        $home = $this->current($request);
        $data = $request->validate([
            'month' => ['required', 'date_format:Y-m'],
            'amount' => ['required', 'regex:/^\d{1,8}(\.\d{1,2})?$/'],
        ]);
        $home->budgets()->updateOrCreate(['month' => $data['month']], ['amount_cents' => Money::cents($data['amount'])]);

        return redirect()->back()->with('status', 'Presupuesto guardado.');
    }
}
