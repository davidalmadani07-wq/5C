<?php

namespace Database\Seeders;

use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

class TeamSeeder extends Seeder
{
    /** Satu tim untuk setiap pelanggan. */
    public function run(): void
    {
        $nama = ['Banua FC', 'Intan United', 'Barito Muda', 'Meratus FC', 'Galuh Stars', 'Martapura City'];

        foreach (User::where('level', 'pelanggan')->orderBy('id')->get() as $ke => $user) {
            Team::create(['user_id' => $user->id, 'name' => $nama[$ke] ?? 'Tim '.($ke + 1)]);
        }
    }
}
