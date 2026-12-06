<?php

namespace Tests\Feature;

use Tests\TestCase;

class AuthAccessTest extends TestCase
{
    public function test_guest_cannot_bypass_protected_routes()
    {
        $protectedUrls = [
            '/admin',
            '/admin/guru',
            '/admin/murid',
            '/admin/nilai',
            '/dashboard/guru',
            '/dashboard/guru/absensi',
            '/dashboard/guru/ulasan',
            '/dashboard/guru/supervisi',
            '/dashboard/murid',
            '/murid/nilai',
            '/murid/absensi',
            '/murid/ulasan',
            '/kepala-sekolah/dashboard',
        ];

        foreach ($protectedUrls as $url) {
            $response = $this->get($url);
            $response->assertRedirect(route('login'));
        }
    }
}
