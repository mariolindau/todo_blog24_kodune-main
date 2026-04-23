<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PostSeeder extends Seeder {
    public function run(): void {
        $this->seedImages();

        $now = now();

        Post::query()->insert([
            [
                'user_id' => 1,
                'title' => 'Talvine garaaži puhastusplaan',
                'slug' => 'talvine-garaazi-puhastusplaan',
                'intro' => 'Panin kirja lihtsa plaani, et nädalavahetusel saaks garaaži puhastada.',
                'featured_image_path' => 'posts/seed-featured.svg',
                'body_html' => '<p>Homme alustan garaaži puhastamisega.</p><p><img src="/storage/posts/seed-body.svg" alt="garaaži pilt" style="max-width:100%;height:auto;"></p><p>Kui keegi mind segama ei tule, saan kiirelt garaaži puhtaks.</p>',
                'published_at' => $now->copy()->subDays(2),
                'created_at' => $now->copy()->subDays(3),
                'updated_at' => $now->copy()->subDays(1),
            ],
            [
                'user_id' => 1,
                'title' => 'Kodu korrastamise nipid',
                'slug' => 'kodu-korrastamise-nipid',
                'intro' => 'Kirjeldan, kuidas hoida kodu korras nii, et vajalikud asjad oleksid alati käeulatuses.',
                'featured_image_path' => null,
                'body_html' => '<p>Esmalt sorteerin kõik asjad vastavalt kasutamise sagedusele.</p><p>Kui põrand on puhas, on hea ja kiire edasi koristada.</p>',
                'published_at' => $now->copy()->subDays(1),
                'created_at' => $now->copy()->subDays(2),
                'updated_at' => $now->copy()->subHours(20),
            ],
            [
                'user_id' => 1,
                'title' => 'Õhtused õppimise harjumused',
                'slug' => 'ohtused-oppimise-harjumused',
                'intro' => 'Väikesed harjumused aitavad hoida tempot ja vähendavad pidevat paanikat.',
                'featured_image_path' => null,
                'body_html' => '<p>Igal õhtul püüan natuke õppida.</p><p>Nii jõuan tähtajaks tööd tehtud.</p>',
                'published_at' => $now->copy()->subHours(12),
                'created_at' => $now->copy()->subDay(),
                'updated_at' => $now->copy()->subHours(8),
            ],
            [
                'user_id' => 1,
                'title' => 'Mustandi näidis postituse jaoks',
                'slug' => 'mustandi-naidis-postitus',
                'intro' => 'See postitus on mustand ja ootab veel toimetamist.',
                'featured_image_path' => null,
                'body_html' => '<p>Siia tuleb hiljem põhjalik ülevaade õppetöö edenemisest ja järgmise nädala eesmärkidest.</p>',
                'published_at' => null,
                'created_at' => $now->copy()->subDay(),
                'updated_at' => $now->copy()->subHours(6),
            ],
            [
                'user_id' => 1,
                'title' => 'Järgmisel nädalal avalduv postitus',
                'slug' => 'jargmisel-nadalal-avaldub-postitus',
                'intro' => 'Ajastatud postitus avalikustatakse järgmisel nädalal pärast viimast kontrolli.',
                'featured_image_path' => null,
                'body_html' => '<p>Kui kõik asjaajamised tehtud, avaldan selle postituse koos täiendavate näidetega.</p>',
                'published_at' => $now->copy()->addDays(5),
                'created_at' => $now->copy()->subHours(12),
                'updated_at' => $now->copy()->subHours(2),
            ],
        ]);
    }

    private function seedImages(): void {
        Storage::disk('public')->put(
            'posts/seed-featured.svg',
            '<svg xmlns="http://www.w3.org/2000/svg" width="1200" height="630"><rect width="1200" height="630" fill="#d8f3dc"/><text x="60" y="320" font-size="56" fill="#1b4332">Garaaži hooldus</text></svg>'
        );

        Storage::disk('public')->put(
            'posts/seed-body.svg',
            '<svg xmlns="http://www.w3.org/2000/svg" width="900" height="480"><rect width="900" height="480" fill="#fefae0"/><text x="40" y="250" font-size="44" fill="#6b705c">Õhtune Garaaži puhastus</text></svg>'
        );
    }
}
