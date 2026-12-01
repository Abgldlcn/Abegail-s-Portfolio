<?php

it('displays Abegail Delicano portfolio page with her portrait', function () {
    $response = $this->get(route('portfolio'));

    $response->assertOk()
        ->assertSee('Abegail Delicano')
        ->assertSee('4th Year BSIT Student')
        ->assertSee('images/abegail-delicano.jpg')
        ->assertSee('Premium Account Seller')
        ->assertSee('Brand Manager')
        ->assertSee('eTAP')
        ->assertSee('IARO')
        ->assertSee('images/projects/etap-system.jpg')
        ->assertSee('images/projects/iaro-website.jpg')
        ->assertSee('C#')
        ->assertSee('MySQL')
        ->assertSee('PHP')
        ->assertSee('CSS')
        ->assertDontSee('(Basic)')
        ->assertSee('Make.com')
        ->assertSee('Google Docs')
        ->assertSee('Gmail')
        ->assertSee('Google Calendar')
        ->assertSee('Microsoft Word')
        ->assertSee('Microsoft Excel')
        ->assertSee('abegaildelicano75@gmail.com')
        ->assertSee('+639351055003')
        ->assertSee('https://www.linkedin.com/in/abegail-delicano-84a1662b5/')
        ->assertSee('Part-Time / Full-Time / Entry-Level')
        ->assertDontSee('OJT');
});

it('validates contact form submissions', function () {
    $response = $this->post(route('portfolio.contact'), []);

    $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
});

it('accepts valid contact form submissions', function () {
    $response = $this->post(route('portfolio.contact'), [
        'name' => 'Maria Santos',
        'email' => 'maria@example.com',
        'subject' => 'Entry-Level Role Inquiry',
        'message' => 'Hello Abegail, we would love to invite you for an interview for our part-time/entry-level role.',
    ]);

    $response->assertRedirect(route('portfolio').'#contact')
        ->assertSessionHas('contact_sent');
});
