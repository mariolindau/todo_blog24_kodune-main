<?php

namespace App\Orchid\Screens\Post;

use App\Models\Post;
use Illuminate\Support\HtmlString;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class PostListScreen extends Screen {
    /**
     * Fetch data to be displayed on the screen.
     *
     * @return array
     */
    public function query(): iterable {
        // TODO autor imeb vilinal :)
        return [
            'posts' => Post::with('author')->latest('id')->paginate(20),
        ];
    }

    /**
     * The name of the screen displayed in the header.
     *
     * @return string|null
     */
    public function name(): ?string {
        return 'Postitused';
    }

    /**
     * The screen's action buttons.
     *
     * @return \Orchid\Screen\Action[]
     */
    public function commandBar(): iterable {
        return [
            Link::make('Loo postitus')
                ->route('platform.posts.create'),
        ];
    }

    /**
     * The screen's layout elements.
     *
     * @return \Orchid\Screen\Layout[]|string[]
     */
    public function layout(): iterable {
        return [
            Layout::table('posts', [
                TD::make('title', 'Pealkiri')->sort(),

                TD::make('author.name', 'Author'), // Autor on alati sama meil.

                TD::make('published_at', 'Olek')
                    ->sort()
                    ->render(function(Post $p) {
                        // Mustand
                        if($p->published_at === null) {
                            return new HtmlString(
                                '<span class="badge bg-secondary">Mustand: '.e($p->getCreatedAtFormattedAttribute()).'</span>'
                            );
                        }
                        // Avaldub tulevikus
                        if($p->published_at->isFuture()) {
                            return new HtmlString(
                                '<span class="badge bg-warning text-dark">Avaldatakse '.e($p->published_at_date).'</span>'
                            );
                        }

                        // Avaldatud
                        return new HtmlString(
                            '<span class="badge bg-success">Avaldatud '.e($p->published_at_date).'</span>'
                        );
                    }),
                
                TD::make('created_at', 'Loodud')
                    ->sort()
                    ->render(fn(Post $p) => $p->created_at_formatted ?? ''),

                // TD::make('Tegevused')
                //     ->alignRight()
                //     ->render(fn(Post $p) => Link::make('Muuda')->route('platform.posts.edit', $p)),
                TD::make('action', 'Tegevused')
                    ->align(TD::ALIGN_CENTER)
                    ->width('120px')
                    ->render(function(Post $p) {
                        return 
                            '<div class="d-flex justify-content-center gap-1">'
                            .

                            Link::make('')
                                ->route('platform.posts.edit', $p->id)
                                ->icon('bs.pencil')
                            .

                            Link::make('') // TODO kustutamine siin ei
                                ->icon('bs.trash')
                                ->confirm('Kas oled kindel, et soovid kustutada')
                                ->route('platform.posts')
                            .'</div>';
                    }),

                ])
            ];
        }
        public function remove(Post $post) {
            $this->deleteFeaturedIfExists($post->featured_image_path);

            $post->delete();

            Toast::info('Postitus kustutatud.');

        return redirect()->route('platform.posts');
    }
}
