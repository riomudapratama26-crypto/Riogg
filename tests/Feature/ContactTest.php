<?php

use App\Mail\ContactMessage;
use App\Models\SchoolProfile;
use Illuminate\Support\Facades\Mail;

test('form kontak mengirim email ke alamat sekolah', function () {
    Mail::fake();

    SchoolProfile::factory()->create(['email' => 'halo@sekolah.test']);

    $this->post(route('contact.store'), [
        'name' => 'Orang Tua Siswa',
        'email' => 'ortu@example.com',
        'subject' => 'Pertanyaan',
        'message' => 'Apakah galeri bisa diakses publik?',
    ])->assertRedirect();

    Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
        return $mail->hasTo('halo@sekolah.test')
            && $mail->data['email'] === 'ortu@example.com';
    });
});

test('form kontak memvalidasi input', function () {
    $this->post(route('contact.store'), [])
        ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
});

test('mailable kontak meng-escape konten berbahaya', function () {
    $mail = new ContactMessage([
        'name' => '<script>alert("nama")</script>',
        'email' => 'ortu@example.com',
        'subject' => '<img src=x onerror=alert(1)>',
        'message' => "<script>alert('pesan')</script>\nHalo",
    ]);

    $html = $mail->render();

    expect($html)
        ->toContain('&lt;script&gt;')
        ->not->toContain('<script>alert("nama")</script>')
        ->not->toContain('<img src=x onerror=alert(1)>');
});
