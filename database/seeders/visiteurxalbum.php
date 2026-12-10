<?php

namespace Database\Seeders;

use App\Models\Album;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class visiteurxalbum extends Seeder
{
    public function run(): void
    {
        $db = DB::connection('pgsql');

        $visiteurIds = $db->table('festivalbd.visiteurs')->pluck('id_visiteur');
        $albumIds = Album::query()->pluck('id_albums');

        if ($visiteurIds->isEmpty() || $albumIds->isEmpty()) {
            return;
        }

        foreach ($visiteurIds as $index => $visiteurId) {
            $count = min($albumIds->count(), ($index % 3) + 1);
            $picks = $albumIds->shuffle()->take($count);

            foreach ($picks as $albumId) {
                $db->table('festivalbd.album_visiteur')->updateOrInsert([
                    'id_visiteur' => $visiteurId,
                    'id_album' => $albumId,
                ]);
            }
        }
    }
}
