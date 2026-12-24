<?php

namespace App\Services;

use App\Models\Household;
use Carbon\CarbonImmutable;

class MonthlySummary
{
    public function forMonth(Household $household, string $month): array
    {
        $start = CarbonImmutable::createFromFormat('!Y-m', $month);
        $end = $start->endOfMonth();
        $movements = $household->movements()->with('member')
            ->whereBetween('occurred_on', [$start->toDateString(), $end->toDateString()])
            ->orderByDesc('occurred_on')->orderByDesc('id')->get();
        $income = $movements->where('type', 'income')->sum('amount_cents');
        $expenses = $movements->where('type', 'expense');
        $spent = $expenses->sum('amount_cents');
        $budget = $household->budgets()->where('month', $month)->value('amount_cents');
        $categories = $expenses->groupBy('category')->map(fn ($items) => $items->sum('amount_cents'))->sortDesc();
        $weeks = [];
        for ($day = 1; $day <= $end->day; $day += 7) {
            $last = min($day + 6, $end->day);
            $weeks[] = [
                'label' => $day.'–'.$last,
                'amount' => $expenses->filter(fn ($item) => $item->occurred_on->day >= $day && $item->occurred_on->day <= $last)->sum('amount_cents'),
            ];
        }

        return compact('movements', 'income', 'spent', 'budget', 'categories', 'weeks') + ['balance' => $income - $spent];
    }
}
