<?php

use Illuminate\Foundation\Console\ClosureCommand;
use Illuminate\Support\Facades\Artisan;

Artisan::command('about-project', function () {
    /** @var ClosureCommand $this */
    $this->info('Explore Pati Laravel Full Stack');
})->purpose('Menampilkan informasi singkat project Explore Pati');
