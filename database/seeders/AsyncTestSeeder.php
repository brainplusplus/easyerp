<?php

namespace Database\Seeders;

use App\Models\Resources\ResUser;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Vectorial1024\LaravelProcessAsync\AsyncTask;

class AsyncTestSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $target = "document.txt";
        echo "mulai";
        $task = new AsyncTask(function () use ($target) {
            echo $target;
            file_put_contents($target, "Hello World!");
        });

// if you are using interfaces, then it is just like this:
// $task = new AsyncTask(new WriteToFileTask($target, $message));

// then start it.
        $task->start();
        echo "finish";
    }
}
