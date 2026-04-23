<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Todo;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;

class PlatformScreen extends Screen
{
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable
    {
        $today = now();
        $stats = [
            'total' => Todo::query()->count(),
            'done' => Todo::query()->where('is_done', true)->count(),
            'open' => Todo::query()->where('is_done', false)->count(),
            'overdue' => Todo::query()
                ->where('is_done', false)
                ->whereNotNull('due_at')
                ->where('due_at', '<', $today)
                ->count(),
            'no_due_date' => Todo::query()->whereNull('due_at')->count(),
            'due_today' => Todo::query()
                ->whereDate('due_at', $today->toDateString())
                ->count(),
        ];

        return [
            'todoStats' => $stats,
            'todoSummary' => [
                'completion_percent' => $stats['total'] > 0
                    ? (int) round(($stats['done'] / $stats['total']) * 100)
                    : 0,
            ],
        ];
    }

    /**
     * The name of the screen displayed in the header.
     */
    public function name(): ?string
    {
        return 'Admini avaleht';
    }

    /**
     * Display header description.
     */
    public function description(): ?string
    {
        return 'Kiire ülevaade ToDo statistikast.';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable
    {
        return [];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]
     */
    public function layout(): iterable
    {
        return [
            Layout::metrics([
                'ToDos kokku' => 'todoStats.total',
                'Tehtud' => 'todoStats.done',
                'Tegemata' => 'todoStats.open',
                'Tähtaeg ületatud' => 'todoStats.overdue',
                'Ilma tähtajata' => 'todoStats.no_due_date',
                'Tähtajaga täna' => 'todoStats.due_today',
            ]),
            Layout::view('orchid.dashboard.todo-summary'),
        ];
    }
}
