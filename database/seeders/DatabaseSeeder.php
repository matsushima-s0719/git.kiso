<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        public function run()
    {
        \App\Models\Article::create([
            'title' => 'タイトル1',
            'comment' => 'Google',
            'url' => 'https://www.google.com/'
        ]);

        \App\Models\Article::create([
            'title' => 'タイトル2',
            'comment' => 'Yahoo! JAPAN',
            'url' => 'https://www.yahoo.co.jp/'
        ]);

        \App\Models\Article::create([
            'title' => 'タイトル3',
            'comment' => 'Qiita',
            'url' => 'https://qiita.com/'
        ]);
    }
    }
}
