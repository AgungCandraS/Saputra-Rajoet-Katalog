<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_page_is_accessible(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
    }

    public function test_contact_form_stores_message_and_shows_success(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Budi Santoso',
            'phone' => '08123456789',
            'email' => 'budi@example.com',
            'message' => 'Halo, saya ingin tanya tentang produk celana kulot rajut.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Budi Santoso',
            'phone' => '08123456789',
        ]);
    }

    public function test_contact_form_requires_name(): void
    {
        $response = $this->post('/contact', [
            'name' => '',
            'phone' => '08123456789',
            'message' => 'Pesan test.',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_contact_form_requires_phone(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Budi Santoso',
            'phone' => '',
            'message' => 'Pesan test.',
        ]);

        $response->assertSessionHasErrors('phone');
    }

    public function test_contact_form_requires_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Budi Santoso',
            'phone' => '08123456789',
            'message' => '',
        ]);

        $response->assertSessionHasErrors('message');
    }

    public function test_contact_form_rejects_overly_long_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Budi Santoso',
            'phone' => '08123456789',
            'message' => str_repeat('A', 2001),
        ]);

        $response->assertSessionHasErrors('message');
    }
}
