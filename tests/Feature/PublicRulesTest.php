<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicRulesTest extends TestCase
{
    public function test_public_rules_page_displays_registration_and_tournament_guidance(): void
    {
        $this->get(route('public.rules'))
            ->assertOk()
            ->assertSee('Kategori Pertandingan')
            ->assertSee('Putra Campuran')
            ->assertSee('Putra Junior Kelas 7')
            ->assertSee('Syarat Pendaftaran')
            ->assertSee('Akumulasi Kartu')
            ->assertSee('Dome Garuda Hitam')
            ->assertSee('Hubungi Panitia via WhatsApp');
    }
}
