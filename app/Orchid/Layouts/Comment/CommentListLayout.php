<?php

namespace App\Orchid\Layouts\Comment;

use App\Models\Comment;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

class CommentListLayout extends Table {
    /**
     * @var string
     */
    protected $target = 'comments';

    /**
     * @return TD[]
     */
    protected function columns(): iterable {
        return [
            TD::make('created_at', 'Aeg')
                ->sort()
                ->render(fn (Comment $c) => optional($c->created_at)->format('d.m.Y H:i:s')),

            TD::make('user', 'Autor')
                ->render(function (Comment $c) {
                    return e($c->user?->name ?? 'Tundmatu');
                }),

            TD::make('post', 'Postitus')
                ->render(function (Comment $c) {
                    if(! $c->post) {
                        return '<span class="text-muted">Puudub</span>';
                    }

                    $url = route('posts.show', $c->post);
                    return '<a href="'.e($url).'" target="_blank">'.e($c->post->title).'</a>';
                }),

            TD::make('comment', 'Kommentaar')
                ->render(function (Comment $c) {
                    $text = (string) $c->comment;
                    $short = mb_strlen($text) > 120 ? mb_substr($text, 0, 120).'...' : $text;
                    return e($short);
                })
                ->filter(TD::FILTER_TEXT),

            TD::make('is_hidden', 'Staatus')
                ->align(TD::ALIGN_CENTER)
                ->filter(
                    Select::make('is_hidden')
                        ->options([
                            '0' => 'Nähtav',
                            '1' => 'Peidetud',
                        ])
                        ->empty('Kõik')
                )
                ->render(function (Comment $c) {
                    return $c->is_hidden
                        ? '<span class="badge bg-warning text-dark">Peidetud</span>'
                        : '<span class="badge bg-success">Nähtav</span>';
                }),

            TD::make('action', 'Tegevused')
                ->alignRight()
                ->render(function (Comment $c) {
                    $toggleIcon = $c->is_hidden ? 'bs.eye' : 'bs.eye-slash';
                    $actions = [];

                    if(mb_strlen((string) $c->comment) > 120) {
                        $actions[] = ModalToggle::make('Ava')
                            ->icon('bs.arrows-fullscreen')
                            ->class('btn text-dark')
                            ->modal('commentPreviewModal')
                            ->modalTitle('Kommentaar #'.$c->id)
                            ->asyncParameters([
                                'comment' => $c->id,
                            ])
                            ->render();
                    }

                    $actions[] = Button::make()
                        ->icon($toggleIcon)
                        ->class('btn text-primary')
                        ->method('toggleHidden', ['comment' => $c->id])
                        ->confirm('Kas oled kindel?')
                        ->render();

                    $actions[] = Button::make()
                        ->icon('bs.trash')
                        ->class('btn text-danger')
                        ->method('remove', ['comment' => $c->id])
                        ->confirm('Kustutamine on lõplik. Kas jätkan?')
                        ->render();

                    return '<div class="d-flex align-items-center gap-2">'.implode('', $actions).'</div>';
                }),
        ];
    }
}
