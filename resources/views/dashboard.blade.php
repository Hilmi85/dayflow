@use('App\Support\Idr')

@php
    $cashflowLabels = array_column($cashflowSeries, 'label');
    $cashflowIncome = array_column($cashflowSeries, 'income');
    $cashflowExpense = array_column($cashflowSeries, 'expense');
@endphp

<x-app-layout>
    <x-slot name="title">Dashboard · {{ config('app.name') }}</x-slot>
    <x-slot name="header">
        <h1 class="truncate text-base font-semibold text-ink">Dashboard</h1>
    </x-slot>

    <div class="space-y-6">
        <!-- Greeting -->
        <section class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="flex items-center gap-2 text-sm font-medium text-accent">
                    <x-icon name="calendar" class="h-4 w-4" />
                    {{ $today->format('l, j F Y') }}
                </p>
                <h2 class="mt-1 text-2xl font-semibold tracking-tight text-ink">{{ $greeting }}, {{ auth()->user()->name }}</h2>
                <p class="mt-1 text-sm text-ink-muted">Here is a calm overview of what is happening today.</p>
            </div>
        </section>

        <!-- Summary tiles -->
        <section aria-label="Monthly and active totals" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium text-ink-muted">Balance this month</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-accent-soft text-accent-soft-ink" aria-hidden="true">
                        <x-icon name="wallet" class="h-[18px] w-[18px]" />
                    </span>
                </div>
                <p class="mt-2 text-2xl font-semibold tracking-tight {{ $balanceThisMonth < 0 ? 'text-danger' : 'text-ink' }}">
                    {{ Idr::format($balanceThisMonth) }}
                </p>
                <p class="mt-2 text-xs text-ink-muted">
                    Income {{ Idr::format($incomeThisMonth) }} &middot; Expense {{ Idr::format($expenseThisMonth) }}
                </p>
            </div>

            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium text-ink-muted">Open tasks</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-accent-soft text-accent-soft-ink" aria-hidden="true">
                        <x-icon name="list-todo" class="h-[18px] w-[18px]" />
                    </span>
                </div>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $openTasks }}</p>
                <p class="mt-2 text-xs text-ink-muted">Tasks not marked done</p>
            </div>

            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium text-ink-muted">Active projects</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-accent-soft text-accent-soft-ink" aria-hidden="true">
                        <x-icon name="folder-kanban" class="h-[18px] w-[18px]" />
                    </span>
                </div>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $activeProjects }}</p>
                <p class="mt-2 text-xs text-ink-muted">Projects currently in motion</p>
            </div>

            <div class="card p-5">
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium text-ink-muted">Active subscriptions</p>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-accent-soft text-accent-soft-ink" aria-hidden="true">
                        <x-icon name="repeat" class="h-[18px] w-[18px]" />
                    </span>
                </div>
                <p class="mt-2 text-2xl font-semibold tracking-tight text-ink">{{ $activeSubscriptions }}</p>
                <p class="mt-2 text-xs text-ink-muted">Recurring services you pay for</p>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <!-- Due today -->
            <div class="card flex flex-col p-5">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-ink">
                        <x-icon name="calendar-clock" class="h-4 w-4 text-ink-muted" />
                        Due today
                    </h3>
                    <span class="rounded-full bg-surface-subtle px-2.5 py-0.5 text-xs font-medium text-ink-muted">{{ $tasksDueToday->count() }}</span>
                </div>

                @if ($tasksDueToday->isEmpty())
                    <div class="mt-4 flex flex-1 flex-col items-start rounded-lg border border-dashed border-line-strong p-4">
                        <p class="text-sm font-medium text-ink">Nothing due today</p>
                        <p class="mt-1 text-xs text-ink-muted">Tasks assigned to today will show up here once projects are added.</p>
                    </div>
                @else
                    <ul class="mt-4 divide-y divide-line-subtle">
                        @foreach ($tasksDueToday as $task)
                            <li class="flex items-start justify-between gap-3 py-2.5 first:pt-0 last:pb-0">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-ink">{{ $task->title }}</p>
                                    @if ($task->project)
                                        <p class="truncate text-xs text-ink-muted">{{ $task->project->title }}</p>
                                    @endif
                                </div>
                                <span class="shrink-0 rounded-full bg-surface-subtle px-2 py-0.5 text-[11px] font-medium text-ink-muted">{{ $task->status->label() }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <!-- Upcoming -->
            <div class="card flex flex-col p-5">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-ink">
                        <x-icon name="clock" class="h-4 w-4 text-ink-muted" />
                        Next 7 days
                    </h3>
                    <span class="rounded-full bg-surface-subtle px-2.5 py-0.5 text-xs font-medium text-ink-muted">{{ $upcomingTasks->count() }}</span>
                </div>

                @if ($upcomingTasks->isEmpty())
                    <div class="mt-4 flex flex-1 flex-col items-start rounded-lg border border-dashed border-line-strong p-4">
                        <p class="text-sm font-medium text-ink">No upcoming deadlines</p>
                        <p class="mt-1 text-xs text-ink-muted">Tasks with a due date in the next week will appear here.</p>
                    </div>
                @else
                    <ul class="mt-4 divide-y divide-line-subtle">
                        @foreach ($upcomingTasks as $task)
                            <li class="flex items-start justify-between gap-3 py-2.5 first:pt-0 last:pb-0">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-ink">{{ $task->title }}</p>
                                    @if ($task->project)
                                        <p class="truncate text-xs text-ink-muted">{{ $task->project->title }}</p>
                                    @endif
                                </div>
                                <span class="shrink-0 text-xs font-medium text-ink-muted">{{ $task->due_on->format('j M') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <!-- Recent notes -->
            <div class="card flex flex-col p-5">
                <div class="flex items-center justify-between gap-3">
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-ink">
                        <x-icon name="notebook-pen" class="h-4 w-4 text-ink-muted" />
                        Recent notes
                    </h3>
                </div>

                @if ($recentNotes->isEmpty())
                    <div class="mt-4 flex flex-1 flex-col items-start rounded-lg border border-dashed border-line-strong p-4">
                        <p class="text-sm font-medium text-ink">No notes yet</p>
                        <p class="mt-1 text-xs text-ink-muted">Your latest notes will be listed here for quick access.</p>
                    </div>
                @else
                    <ul class="mt-4 divide-y divide-line-subtle">
                        @foreach ($recentNotes as $note)
                            <li class="py-2.5 first:pt-0 last:pb-0">
                                <p class="truncate text-sm font-medium text-ink">{{ $note->title }}</p>
                                <p class="mt-0.5 text-xs text-ink-muted">Updated {{ $note->updated_at->diffForHumans() }}</p>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <!-- Subscriptions due soon -->
        <section class="card p-5">
            <div class="flex items-center justify-between gap-3">
                <h3 class="flex items-center gap-2 text-sm font-semibold text-ink">
                    <x-icon name="repeat" class="h-4 w-4 text-ink-muted" />
                    Subscriptions due in the next 7 days
                </h3>
                <a href="{{ route('subscriptions.index') }}" class="inline-flex min-h-7 items-center gap-1 rounded-md bg-accent-soft px-1.5 py-0 text-xs font-semibold text-accent-soft-ink transition hover:opacity-80">
                    All subscriptions
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            @if ($dueSoonSubscriptions->isEmpty())
                <p class="mt-3 text-sm text-ink-muted">No active subscriptions are due in the next 7 days.</p>
            @else
                <ul class="mt-3 divide-y divide-line-subtle">
                    @foreach ($dueSoonSubscriptions as $subscription)
                        <li class="flex items-center justify-between gap-3 py-2.5 first:pt-0 last:pb-0">
                            <span class="truncate text-sm font-medium text-ink">{{ $subscription->name }}</span>
                            <span class="shrink-0 text-xs font-medium text-warning">{{ $subscription->next_payment_on->format('j M') }} &middot; {{ Idr::format($subscription->price) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <!-- Cash flow chart with text equivalent -->
        <section class="card p-5" aria-labelledby="cashflow-heading">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 id="cashflow-heading" class="flex items-center gap-2 text-sm font-semibold text-ink">
                        <x-icon name="chart-column" class="h-4 w-4 text-ink-muted" />
                        Cash flow &mdash; last 6 months
                    </h3>
                    <p class="mt-1 text-xs text-ink-muted">Income and expense totals per month in IDR.</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-medium text-ink-muted">
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-success" aria-hidden="true"></span>Income</span>
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-full bg-danger" aria-hidden="true"></span>Expense</span>
                </div>
            </div>

            <div class="mt-4 h-56">
                <canvas
                    data-chart="finance-months"
                    data-labels="{{ json_encode($cashflowLabels) }}"
                    data-income="{{ json_encode($cashflowIncome) }}"
                    data-expense="{{ json_encode($cashflowExpense) }}"
                    role="img"
                    aria-label="Bar chart comparing monthly income and expenses over the last six months. The same data is available in the table below."
                ></canvas>
            </div>

            <details class="mt-4 rounded-lg border border-line bg-surface-muted/50 px-4 py-2">
                <summary class="inline-flex min-h-7 cursor-pointer items-center gap-1 rounded-md border border-line bg-surface-muted px-1.5 py-0 text-xs font-semibold text-ink-muted transition hover:bg-surface-subtle hover:text-ink"><x-icon name="columns-3" class="h-3.5 w-3.5" />View as table</summary>
                <div class="mt-2 overflow-x-auto pb-1">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-xs uppercase tracking-wide text-ink-muted">
                            <tr>
                                <th scope="col" class="py-2 pe-4 font-semibold">Month</th>
                                <th scope="col" class="py-2 pe-4 text-right font-semibold">Income</th>
                                <th scope="col" class="py-2 text-right font-semibold">Expense</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-line-subtle">
                            @foreach ($cashflowSeries as $month)
                                <tr>
                                    <th scope="row" class="py-2 pe-4 font-medium text-ink">{{ $month['label'] }}</th>
                                    <td class="py-2 pe-4 text-right text-success">{{ Idr::format($month['income']) }}</td>
                                    <td class="py-2 text-right text-danger">{{ Idr::format($month['expense']) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </details>
        </section>
    </div>
</x-app-layout>
