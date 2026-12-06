<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('edusync:seed-awal', function () {
    if (User::query()->exists()) {
        $this->info('Data sudah ada, seed dilewati.');

        return 0;
    }

    if (app()->isProduction() && config('edusync.seed_password') === 'password') {
        $this->error('SEED_PASSWORD belum diatur. Isi variabel SEED_PASSWORD di Railway dengan password yang kuat.');

        return 1;
    }

    $this->call('db:seed', ['--force' => true]);
})->purpose('Isi data contoh hanya jika database masih kosong');
