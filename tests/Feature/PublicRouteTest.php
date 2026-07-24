<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicRouteTest extends TestCase
{
    public function test_public_pages_can_be_accessed(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/destinasi')->assertStatus(200);
        $this->get('/galeri')->assertStatus(200);
        $this->get('/kuliner')->assertStatus(200);
        $this->get('/rekomendasi-rute')->assertStatus(200);
        $this->get('/tentang')->assertStatus(200);
        $this->get('/kontak')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/admin/login')->assertStatus(200);
    }

    public function test_protected_pages_redirect_guest_to_login(): void
    {
        $this->get('/dashboard')->assertStatus(302);
        $this->get('/favorit')->assertStatus(302);
        $this->get('/profil')->assertStatus(302);
        $this->get('/riwayat-aktivitas')->assertStatus(302);

        $this->get('/admin')->assertStatus(302);
        $this->get('/admin/kategori')->assertStatus(302);
        $this->get('/admin/destinasi')->assertStatus(302);
        $this->get('/admin/galeri')->assertStatus(302);
        $this->get('/admin/user')->assertStatus(302);
        $this->get('/admin/review')->assertStatus(302);
        $this->get('/admin/pesan')->assertStatus(302);
    }
}