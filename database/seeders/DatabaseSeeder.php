<?php

namespace Database\Seeders;

use App\Models\Media;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ---------- Media ----------
        $items = [
            ['Attack on Titan', 'anime', 'Action', 'Umat manusia bertahan hidup di balik tembok raksasa.', 2013],
            ['Frieren: Beyond Journey\'s End', 'anime', 'Fantasy', 'Penyihir elf menelusuri jejak perjalanan setelah sang pahlawan wafat.', 2023],
            ['Your Lie in April', 'anime', 'Drama', 'Pianis muda kehilangan pendengaran musiknya lalu bertemu seorang violinis.', 2014],
            ['Crash Landing on You', 'drama', 'Romance', 'Pewaris chaebol Korea Selatan mendarat darurat di Korea Utara.', 2019],
            ['Goblin', 'drama', 'Fantasy', 'Goblin abadi mencari pengantin yang dapat mengakhiri hidupnya.', 2016],
            ['My Mister', 'drama', 'Drama', 'Dua orang yang sama-sama lelah saling menguatkan.', 2018],
            ['One Piece', 'manga', 'Adventure', 'Petualangan bajak laut topi jerami mencari harta karun legendaris.', 1997],
            ['Solo Leveling', 'manga', 'Action', 'Pemburu terlemah mendapat kekuatan untuk naik level tanpa batas.', 2018],
            ['Vagabond', 'manga', 'Historical', 'Kisah fiksi hidup samurai Miyamoto Musashi.', 1998],
            ['Monster', 'manga', 'Psychological', 'Dokter bedah memburu pasien yang tumbuh menjadi pembunuh.', 1994],
            ['Sword Art Online', 'light_novel', 'Fantasy', 'Ribuan pemain terjebak di dalam game VR mematikan.', 2009],
            ['Overlord', 'light_novel', 'Fantasy', 'Pemain game terjebak di dunia game sebagai penguasa undead.', 2010],
            ['Spice and Wolf', 'light_novel', 'Romance', 'Pedagang keliling bertemu dewi serigala panen.', 2006],
        ];

        $ids = [];
        foreach ($items as [$title, $type, $genre, $description, $year]) {
            $ids[$title] = Media::updateOrCreate(
                ['title' => $title],
                [
                    'type' => $type,
                    'genre' => $genre,
                    'description' => $description,
                    'release_year' => $year,
                ]
            )->id;
        }

        // ---------- Pengguna ----------
        $users = [
            ['Aldi Pratama', 'aldi@flipplay.test'],
            ['Bunga Lestari', 'bunga@flipplay.test'],
            ['Cahya Nugraha', 'cahya@flipplay.test'],
        ];

        $created = [];
        foreach ($users as [$name, $email]) {
            $created[] = User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'password' => Hash::make('password')]
            );
        }

        // ---------- Koleksi awal (pivot) ----------
        $created[0]->media()->syncWithoutDetaching([
            $ids['Attack on Titan'], $ids['One Piece'], $ids['Solo Leveling'],
        ]);
        $created[1]->media()->syncWithoutDetaching([
            $ids['Crash Landing on You'], $ids['Goblin'], $ids['One Piece'],
        ]);
        $created[2]->media()->syncWithoutDetaching([
            $ids['Frieren: Beyond Journey\'s End'],
        ]);
    }
}
