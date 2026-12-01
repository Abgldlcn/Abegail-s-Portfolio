<?php

use Illuminate\Support\Facades\File;

it('displays Abegail Delicano portfolio page with her portrait', function () {
    $response = $this->get(route('portfolio'));

    $response->assertOk()
        ->assertSee('Abegail Delicano')
        ->assertSee('4th Year BSIT Student')
        ->assertSee('images/abegail-delicano.jpg')
        ->assertSee('images/favicon.png')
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

it('displays the tailored printable resume page', function () {
    $response = $this->get(route('portfolio.resume'));

    $response->assertOk()
        ->assertSee('Abegail Delicano')
        ->assertSee('Davao Del Sur State College')
        ->assertSee('Outbound Cold Calling')
        ->assertSee('MALALAG VIRTUAL ASSISTANT WORKSHOP');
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

it('exports a static portfolio site with CNAME and assets', function () {
    $outputDir = storage_path('framework/testing/static-export');

    $this->artisan('portfolio:export', ['output' => $outputDir])
        ->assertSuccessful();

    expect(file_exists($outputDir.'/index.html'))->toBeTrue()
        ->and(file_exists($outputDir.'/CNAME'))->toBeTrue()
        ->and(trim(file_get_contents($outputDir.'/CNAME')))->toBe('abgldlcn.com')
        ->and(file_exists($outputDir.'/images/abegail-delicano.jpg'))->toBeTrue()
        ->and(file_get_contents($outputDir.'/index.html'))->toContain('./images/abegail-delicano.jpg');

    File::deleteDirectory($outputDir);
});
