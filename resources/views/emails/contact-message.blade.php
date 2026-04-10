<div style="font-family: Arial, sans-serif; color: #222; line-height: 1.6;">
    <h2>Pesan Kontak Baru</h2>

    <p><strong>Nama:</strong> {{ $contact['name'] }}</p>
    <p><strong>Email Pengirim:</strong> {{ $contact['email'] }}</p>
    <p><strong>Subjek:</strong> {{ $contact['subject'] }}</p>

    <p><strong>Pesan:</strong></p>
    <p>{!! nl2br(e($contact['message'])) !!}</p>

    <hr>
    <p>Pesan ini dikirim dari formulir kontak website.</p>
</div>
