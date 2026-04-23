<?php

namespace Database\Seeders;

use App\Models\Todo;
use Illuminate\Database\Seeder;

class TodoSeeder extends Seeder {
    public function run(): void {
        $now = now();

        Todo::query()->insert([
            [
                'name' => 'Korista töölaud',
                'description' => 'Võta vanad paberid ära ja jäta alles ainult vajalikud märkmed.',
                'is_done' => true,
                'due_at' => null,
                'created_at' => $now->copy()->subDays(5),
                'updated_at' => $now->copy()->subDays(4),
            ],
            [
                'name' => 'Maksa elektriarve',
                'description' => null,
                'is_done' => true,
                'due_at' => $now->copy()->addDays(1),
                'created_at' => $now->copy()->subDays(2),
                'updated_at' => $now->copy()->subHours(3),
            ],
            [
                'name' => 'Osta piima ja leiba',
                'description' => null,
                'is_done' => false,
                'due_at' => null,
                'created_at' => $now->copy()->subDay(),
                'updated_at' => $now->copy()->subDay(),
            ],
            [
                'name' => 'Saada praktika aruanne',
                'description' => 'Lisa faili lõppu kokkuvõte ja kontrolli õigekiri enne saatmist.',
                'is_done' => false,
                'due_at' => $now->copy()->subDays(2),
                'created_at' => $now->copy()->subDays(3),
                'updated_at' => $now->copy()->subDays(1),
            ],
        ]);
    }
}
