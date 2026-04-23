<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Seeder;

class CommentSeeder extends Seeder {
    public function run(): void {
        $posts = Post::query()->orderBy('id')->get()->keyBy('slug');
        $now = now();

        $rows = [
            [
                'post_slug' => 'kevadine-aiatoode-plaan',
                'user_id' => 2,
                'comment' => 'Väga hea plaan, eriti meeldis mõte alustada peenarde puhastamisest juba hommikul, sest nii jääb õhtuks rohkem aega kastmiseks ja rahulikuks korrastamiseks.',
                'is_hidden' => false,
            ],
            [
                'post_slug' => 'kevadine-aiatoode-plaan',
                'user_id' => 3,
                'comment' => 'Soovitan lisada ka komposti, siis püsib muld niiskem ja taimed kasvavad ühtlasemalt.',
                'is_hidden' => false,
            ],
            [
                'post_slug' => 'kevadine-aiatoode-plaan',
                'user_id' => 4,
                'comment' => 'Ma proovisin sama järjekorda eelmisel kevadel ja tulemused olid väga head.',
                'is_hidden' => true,
            ],
            [
                'post_slug' => 'kodukontori-korrastamise-nipid',
                'user_id' => 2,
                'comment' => 'Kasutan sama süsteemi ja failid leiab tõesti kiiremini üles kui kõik on jaotatud kaustadesse.',
                'is_hidden' => false,
            ],
            [
                'post_slug' => 'kodukontori-korrastamise-nipid',
                'user_id' => 3,
                'comment' => 'Hea meeldetuletus, et töölaual võiks olla ainult see, mida täna reaalselt vaja on.',
                'is_hidden' => true,
            ],
            [
                'post_slug' => 'ohtused-oppimise-harjumused',
                'user_id' => 4,
                'comment' => 'Õhtune lühike plaan aitab mul samuti hommikul palju kiiremini tööle saada.',
                'is_hidden' => false,
            ],
            [
                'post_slug' => 'ohtused-oppimise-harjumused',
                'user_id' => 2,
                'comment' => 'Mulle sobib hästi, kui panen järgmise päeva kaks eesmärki juba õhtul kirja.',
                'is_hidden' => true,
            ],
        ];

        $insert = [];
        foreach($rows as $index => $row) {
            $post = $posts->get($row['post_slug']);
            if(! $post) {
                continue;
            }

            $insert[] = [
                'post_id' => $post->id,
                'user_id' => $row['user_id'],
                'comment' => $row['comment'],
                'is_hidden' => $row['is_hidden'],
                'ip_address' => '127.0.0.'.($index + 1),
                'created_at' => $now->copy()->subHours(18 - $index),
                'updated_at' => $now->copy()->subHours(18 - $index),
            ];
        }

        if($insert !== []) {
            Comment::query()->insert($insert);
        }
    }
}
