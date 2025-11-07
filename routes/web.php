<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return 'Hello World';
});

Route::get('/tambah', function () {
    DB::table('mahasiswa')->insert([
        'nama' => 'Ardi',
        'nim' => '23123456'
    ]);
    return 'Data berhasil ditambahkan!';
});

