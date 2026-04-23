<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Reaction;
use Illuminate\Database\Seeder;

class ReactionSeeder extends Seeder {
    public function run(): void {
        $posts = Post::query()->orderBy('id')->get()->keyBy('slug');
        $now = now();

        $rows = [
            // 3 reaktsiooni (domineerib value=1)
            ['post_slug' => 'kevadine-aiatoode-plaan', 'user_id' => 2, 'value' => 1],
            ['post_slug' => 'kevadine-aiatoode-plaan', 'user_id' => 3, 'value' => 1],
            ['post_slug' => 'kevadine-aiatoode-plaan', 'user_id' => 4, 'value' => 2],

            // 2 reaktsiooni (domineerib value=2)
            ['post_slug' => 'kodukontori-korrastamise-nipid', 'user_id' => 2, 'value' => 2],
            ['post_slug' => 'kodukontori-korrastamise-nipid', 'user_id' => 4, 'value' => 2],

            // 1 reaktsioon (value=3)
            ['post_slug' => 'ohtused-oppimise-harjumused', 'user_id' => 3, 'value' => 3],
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
                'value' => $row['value'],
                'created_at' => $now->copy()->subHours(10 - $index),
                'updated_at' => $now->copy()->subHours(10 - $index),
            ];
        }

        if($insert !== []) {
            Reaction::query()->insert($insert);
        }
    }
}
