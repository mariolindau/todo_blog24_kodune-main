# Piltide majandamine (KONTROLL)
.env failis 
```
APP_URL=http://127.0.0.1:8000

mitte APP_URL=http://localhost
```
# Author veerg Postituste nimekirja
Fail: app\Orchid\Screens\Post\PostListScreen.php

Meetod: layout
Lisada peale pealkirja: TD::make('author.name', 'Autor'), 

# ToDo List filter Ei tööta jätkuvalt
See 0 ja 1 on PHP puhul probleem. Jääb nii nagu on, ei hakka mingit veidrat häkki tekitama

# Avaleht Admin menüüs esimeseks
Fail: app\Orchid\PlatformProvider.php

Meetod: menu()

Menu::make('Avaleht')
        ->icon('bs.house')
        ->url('/home')
        ->title('Avaleht'),

# /home laiuse muutmine (admin)
resources\views\home.blade.php muuda 
```
<div class="col-md-8">
selleks
<div class="col-md-12">
```

# Piltide puhastus
Link menüüsse app\Orchid\PlatformProvider.php
```
Menu::make('Piltide puhastus')
        //->title('Seaded')
        ->icon('bs.trash')
        ->route('platform.settings.attachments')
        ->permission('platform.settings.attachments'),

Lisa ka õigus lõppu
->addPermission('platform.settings.attachments', 'Piltide puhastus')
```
Ja anna need õigused ka adminnile.

NB! See fail enne ja siis route
Luua käsurealt fail app\Orchid\Screens\Settings\AttachmentCleanupScreen.php

Route: routes\platform.php ja klassi faili loomine
```
php artisan orchid:screen Settings/AttachmentCleanupScreen

Route::screen('settings/attachments', AttachmentCleanupScreen::class)
    ->name('platform.settings.attachments');
```

# Meeldimiste osa
Esmalt teeme seaded
```
php artisan orchid:screen Settings/ReactionSettingsScreen
```

Lisame route routes\platform.php
```
Route::screen('settings/reactions', ReactionSettingsScreen::class)
    ->name('platform.settings.reactions');
```

Lisame lingi adminnile ja õigused ja anna, siis adminnile ka ligipääs. app\Orchid\PlatformProvider.php
```
Menu::make('Reaktsioonid')
        ->icon('bs.emoji-smile')
        ->route('platform.settings.reactions'),

LÕPUS!
->addPermission('platform.settings', 'Meeldimised'),
```

Meeldimiste kontroller salvestamiseks
```
php artisan make:controller ReactionController
```

Lisa avaliku vaate reaktsioonid routes\web.php
```
Route::post('/posts/{post:slug}/reactions', [ReactionController::class, 'store'])
    ->middleware('auth')
    ->name('reactions.store');
```

Postituse vaates resources\views\posts\show.blade.php eemalda kommentaarid meeldimiste osas (see fail on muutunud natuke rohkem) JAGADA

PostContolleris app\Http\Controllers\PostController.php muuta show() osa. Lisada juurde
```
->with(['myReaction'])
->withCount([
        'reactions as reaction_1_count' => fn ($q) => $q->where('value', 1),
        'reactions as reaction_2_count' => fn ($q) => $q->where('value', 2),
        'reactions as reaction_3_count' => fn ($q) => $q->where('value', 3),
        'reactions as reactions_total'  => fn ($q) => $q,
])
->firstOrFail();
```

Muuta app\Http\Controllers\PostController.php index() query() osa.
```
$posts = Post::query()
        ->published()   // scopePublished => Post mudelis
        ->withCount('comments')
        ->withAvg('reactions', 'value')  // <-- UUS
        ->latest('published_at')
        ->paginate(5);
```


# Notification osa

Loome Noticication faili. Eemalda toMail() meetod
```
php artisan make:notification PostPublished
```

Lisa faili app\Orchid\Screens\Post\PostEditScreen.php save() meetodi 
TODO Notification osasse
```
$newPublishedAt = $post->published_at;

$justBecamePublished =
        empty($oldPublishedAt)
        && !empty($newPublishedAt)
        && $newPublishedAt <= now();

if ($justBecamePublished) {
        $publisher = $request->user();

        User::query()
        ->whereKeyNot($publisher->id)
        ->each(function ($user) use ($post, $publisher) {
                $user->notify(new \App\Notifications\PostPublished(
                $post,
                $publisher->name ?? $publisher->email
                ));
        });
}
```

Muuda routes\web.php

```
// Notification osa
Route::middleware('auth')->group(function () {

    Route::post('/notifications/{id}/read', function (Request $request, string $id) {
        $n = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $n->markAsRead();

        $url = data_get($n->data, 'public_url', route('home'));
        return redirect($url);
    })->name('notifications.read');

    Route::post('/notifications/read-all', function (Request $request) {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);
        return back();
    })->name('notifications.readAll');
});
```

Jaga resources\views\layouts\nav.blade.php faili (1:1)

# Teated Toast lahendusega

Loo käsitsi fail resources\views\partials\toast.blade.php (OLI JUBA OLEMAS)

Lisa faili resources\views\layouts\app.blade.php
```
{{-- Teated --}}
@include('partials.toast')
```

# Parandused
ReactionController store sisu muudetud (järjekord)
resources\views\partials\toast.blade.php
app\Http\Controllers\ReactionController.php
resources\views\posts\show.blade.php
resources\views\partials\comment-form.blade.php
resources\views\layouts\app.blade.php

# Kommentaaride haldus (uus funktsionaalsus)
```
php artisan make:notification CommentModerated

php artisan orchid:screen Comment/CommentListScreen
php artisan orchid:table Comment/CommentListLayout


routes\platform.php 
Route::screen('comments', CommentListScreen::class)->name('platform.comments');

app\Orchid\PlatformProvider.php Link ja permission

Paranda faili: app\Models\Comment.php 
use AsSource, Filterable;
```

# Kommentaaride logimine
Muuda: config\logging.php => channels
storage/logs/comment_audit-YYYY-MM-DD.log daily log
```
'comment_audit' => [
    'driver' => 'daily',
    'path' => storage_path('logs/comment_audit.log'),
    'level' => 'info',
    'days' => 30, // hoiab 30 päeva, vali endale sobiv
],
```

Teeme 3 event’i, sest meil on 3 olulist audit-sündmust: app/Events/...
Listener: üks koht, mis kirjutab logisse app/Listeners/WriteCommentAuditLog.php
```
php artisan make:event CommentCreated
php artisan make:event CommentCreateRejected
php artisan make:event CommentVisibilityChanged
php artisan make:event CommentDeleted

php artisan make:listener WriteCommentAuditLog
```

Muuda faili app/Providers/AppServiceProvider.php boot() osa

# Statistika Dashboard leht

Muudetud 100% - routes\web.php

Loo kaust Services ja fail: app\Services\DashboardStats.php

Muuda HomeController.php


