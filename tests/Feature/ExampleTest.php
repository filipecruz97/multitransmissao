<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_institutional_pages_render_successfully(): void
    {
        $paths = ['/', '/servicos', '/sobre', '/produtos', '/carros-antigos', '/contato', '/sitemap.xml'];

        foreach ($paths as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_contact_form_stores_valid_message_and_blocks_honeypot_spam(): void
    {
        $this->postJson('/contato', [
            'name' => 'Filipe Teste',
            'phone' => '(41) 99846-0098',
            'vehicle' => 'Audi A3 DSG',
            'service' => 'Câmbio DSG (Audi / Volkswagen)',
            'message' => 'Ruído metálico nas trocas entre 1ª e 2ª marcha.',
        ])->assertOk()->assertJson(['ok' => true]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Filipe Teste',
            'vehicle' => 'Audi A3 DSG',
        ]);

        // Bot filling honeypot field must not be stored
        $this->postJson('/contato', [
            'website' => 'https://spam.bot',
            'name' => 'Spam Bot',
            'phone' => '123456789',
            'message' => 'Spam message here',
        ])->assertOk();

        $this->assertDatabaseMissing('contact_messages', [
            'name' => 'Spam Bot',
        ]);
    }
}
