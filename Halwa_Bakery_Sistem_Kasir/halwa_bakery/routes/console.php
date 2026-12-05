<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('halwa:info', function () {
    $this->info('Sistem Informasi Kasir Halwa Bakery');
})->purpose('Menampilkan informasi aplikasi');
