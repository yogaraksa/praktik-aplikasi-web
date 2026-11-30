<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Halaman bawaan Breeze (lupa password, verifikasi email) memakai @vite.
        // Tanpa ini, tes gagal di komputer yang belum menjalankan `npm run build`.
        $this->withoutVite();
    }
}
