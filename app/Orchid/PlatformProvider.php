<?php

declare(strict_types=1);

namespace App\Orchid;

use App\Models\Comment;
use App\Models\Post;
use App\Models\Todo;
use Orchid\Platform\Dashboard;
use Orchid\Platform\ItemPermission;
use Orchid\Platform\OrchidServiceProvider;
use Orchid\Screen\Actions\Menu;

class PlatformProvider extends OrchidServiceProvider
{
    /**
     * Bootstrap the application services.
     *
     * @param Dashboard $dashboard
     *
     * @return void
     */
    public function boot(Dashboard $dashboard): void
    {
        parent::boot($dashboard);

        // ...
    }

    /**
     * Register the application menu.
     *
     * @return Menu[]
     */
    public function menu(): array
    {
        return [
            Menu::make('Avaleht')
                ->icon('bs.house')
                ->url('/') // /home kui sisseloginud kasutaja
                ->title('Avaleht'), 

            Menu::make('Admini avaleht')
                ->icon('bs.speedometer2')
                ->title('Admin')
                ->route(config('platform.index')),

            // Menu::make('Sample Screen')
            //     ->icon('bs.collection')
            //     ->route('platform.example')
            //     ->badge(fn () => 6),

            // Menu::make('Form Elements')
            //     ->icon('bs.card-list')
            //     ->route('platform.example.fields')
            //     ->active('*/examples/form/*'),

            // Menu::make('Layouts Overview')
            //     ->icon('bs.window-sidebar')
            //     ->route('platform.example.layouts'),

            // Menu::make('Grid System')
            //     ->icon('bs.columns-gap')
            //     ->route('platform.example.grid'),

            // Menu::make('Charts')
            //     ->icon('bs.bar-chart')
            //     ->route('platform.example.charts'),

            // Menu::make('Cards')
            //     ->icon('bs.card-text')
            //     ->route('platform.example.cards')
            //     ->divider(),

            Menu::make('To-Do Nimekiri')
                ->icon('bs.check2-square')
                ->route('platform.todos')
                ->permission('platform.todos')
                ->title('Ise loodud')->badge(
                    function() {
                        $total = Todo::count();
                        $open = Todo::where('is_done', false)->count();
                        return "{$open} / {$total}";
                    }
                ),
            
            Menu::make('Postitused')
                ->icon('bs.file-text')
                ->route('platform.posts')
                ->permission('platform.posts')                
                ->badge(function() {
                    $today = now()->toDateString();

                    $stats = Post::selectRaw(
                        'COUNT(*) as total, SUM(CASE WHEN published_at IS NOT NULL
                        AND DATE(published_at) <= ? THEN 1 ELSE 0 END) as published',
                        [$today]
                    )->first();

                    $published  = (int) ($stats->published ?? 0);
                    $total      = (int) ($stats->total ?? 0);
                    $unPublished  = $total - $published;

                    return "{$unPublished} / {$published} / {$total}";
                }),

            // Kommentaaride haldus
            Menu::make('Kommentaarid')
                ->icon('bs.chat-left-text')
                ->route('platform.comments')
                ->permission('platform.comments')
                ->badge(function() {
                    $total = Comment::count();
                    $hidden = Comment::where('is_hidden', true)->count();
                    return "{$hidden}/{$total}";
                }),

            // See on SEADED osa juba
            Menu::make('Kommentaarid')
                ->title('Seaded')
                ->icon('bs.chat-dots')
                ->route('platform.settings.comments')
                ->permission('platform.settings.comments'),

            Menu::make('Piltide puhastus')
                ->icon('bs.trash')
                ->route('platform.settings.attachments')
                ->permission('platform.settings.attachments'),

            Menu::make('Reaktsioonid')
                ->icon('bs.emoji-smile')
                ->route('platform.settings.reactions'),

            Menu::make(__('Users'))
                ->icon('bs.people')
                ->route('platform.systems.users')
                ->permission('platform.systems.users')
                ->title(__('Access Controls')),

            Menu::make(__('Roles'))
                ->icon('bs.shield')
                ->route('platform.systems.roles')
                ->permission('platform.systems.roles')
                ->divider(),

        ];
    }

    /**
     * Register permissions for the application.
     *
     * @return ItemPermission[]
     */
    public function permissions(): array
    {
        return [
            ItemPermission::group(__('System'))
                ->addPermission('platform.systems.roles', __('Roles'))
                ->addPermission('platform.systems.users', __('Users')),
            
            ItemPermission::group('Ise loodud')
                ->addPermission('platform.todos', 'ToDo haldamine')
                ->addPermission('platform.comments', 'Kommentaaride haldamine'),

            ItemPermission::group('Blogi')                
                ->addPermission('platform.posts', 'Postituste haldus'),
            
            ItemPermission::group('Seaded')
                // TODO Kolm veel tulevikus juurde
                ->addPermission('platform.settings.comments', 'Kommentaarid')
                ->addPermission('platform.settings.attachments', 'Piltide puhastus')
                ->addPermission('platform.settings', 'Meeldimised')
        ];
    }
}
