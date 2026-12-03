<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('about:shop', function () {
    $this->info('Чудо Обувь — интернет-магазин на Laravel.');
})->purpose('Показать информацию о магазине');
