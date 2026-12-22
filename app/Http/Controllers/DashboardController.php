<?php

namespace App\Http\Controllers;

use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Enums\TransactionType;
use App\Support\Decimal;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the authenticated user's dashboard summary, derived from module data.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $today = Carbon::now()->startOfDay();
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();
        $lookahead = $today->copy()->addDays(7);

        $incomeThisMonth = Decimal::formatMinor(Decimal::toMinor((string) $user->transactions()
            ->where('type', TransactionType::Income->value)
            ->whereDate('occurred_on', '>=', $monthStart->toDateString())
            ->whereDate('occurred_on', '<=', $monthEnd->toDateString())
            ->sum('amount')));

        $expenseThisMonth = Decimal::formatMinor(Decimal::toMinor((string) $user->transactions()
            ->where('type', TransactionType::Expense->value)
            ->whereDate('occurred_on', '>=', $monthStart->toDateString())
            ->whereDate('occurred_on', '<=', $monthEnd->toDateString())
            ->sum('amount')));

        $openTasks = $user->tasks()
            ->where('status', '!=', TaskStatus::Done->value)
            ->count();

        $tasksDueToday = $user->tasks()
            ->with('project:id,title')
            ->where('status', '!=', TaskStatus::Done->value)
            ->whereDate('due_on', $today->toDateString())
            ->orderBy('id')
            ->limit(5)
            ->get();

        $upcomingTasks = $user->tasks()
            ->with('project:id,title')
            ->where('status', '!=', TaskStatus::Done->value)
            ->whereDate('due_on', '>', $today->toDateString())
            ->whereDate('due_on', '<=', $lookahead->toDateString())
            ->orderBy('due_on')
            ->limit(5)
            ->get();

        $activeProjects = $user->projects()
            ->where('status', ProjectStatus::Active->value)
            ->count();

        $activeSubscriptions = $user->subscriptions()
            ->where('is_active', true)
            ->count();

        $dueSoonSubscriptions = $user->subscriptions()
            ->where('is_active', true)
            ->whereDate('next_payment_on', '>=', $today->toDateString())
            ->whereDate('next_payment_on', '<=', $lookahead->toDateString())
            ->orderBy('next_payment_on')
            ->get();

        $cashflowStart = $today->copy()->subMonths(5)->startOfMonth();
        $cashflowBuckets = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = $today->copy()->startOfMonth()->subMonths($i);
            $cashflowBuckets[$month->format('Y-m')] = [
                'label' => $month->format('M Y'),
                'income' => 0,
                'expense' => 0,
            ];
        }

        $cashflowTransactions = $user->transactions()
            ->whereDate('occurred_on', '>=', $cashflowStart->toDateString())
            ->whereDate('occurred_on', '<=', $monthEnd->toDateString())
            ->get(['type', 'amount', 'occurred_on']);

        foreach ($cashflowTransactions as $transaction) {
            $key = $transaction->occurred_on->format('Y-m');

            if (! isset($cashflowBuckets[$key])) {
                continue;
            }

            $minor = Decimal::toMinor((string) $transaction->amount);
            $type = $transaction->type === TransactionType::Income ? 'income' : 'expense';
            $cashflowBuckets[$key][$type] += $minor;
        }

        $cashflowSeries = array_values(array_map(fn (array $bucket) => [
            'label' => $bucket['label'],
            'income' => Decimal::formatMinor($bucket['income']),
            'expense' => Decimal::formatMinor($bucket['expense']),
        ], $cashflowBuckets));

        return view('dashboard', [
            'today' => $today,
            'cashflowSeries' => $cashflowSeries,
            'dueSoonSubscriptions' => $dueSoonSubscriptions,
            'greeting' => $this->greeting(Carbon::now()),
            'incomeThisMonth' => $incomeThisMonth,
            'expenseThisMonth' => $expenseThisMonth,
            'balanceThisMonth' => Decimal::formatMinor(
                Decimal::toMinor($incomeThisMonth) - Decimal::toMinor($expenseThisMonth)
            ),
            'openTasks' => $openTasks,
            'tasksDueToday' => $tasksDueToday,
            'upcomingTasks' => $upcomingTasks,
            'activeProjects' => $activeProjects,
            'activeSubscriptions' => $activeSubscriptions,
            'recentNotes' => $user->notes()->latest('updated_at')->limit(4)->get(),
        ]);
    }

    private function greeting(Carbon $now): string
    {
        return match (true) {
            $now->hour < 12 => 'Good morning',
            $now->hour < 18 => 'Good afternoon',
            default => 'Good evening',
        };
    }
}
