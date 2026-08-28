<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesan Baru Masuk</title>
</head>
<body style="font-family: Arial, sans-serif; background:#f1f5f9; padding:24px; margin:0;">
    <div style="max-width:600px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;">
        <div style="background:#0a111f;padding:24px;">
            <h2 style="color:#fff;margin:0;">Pesan Baru dari Website</h2>
        </div>
        <div style="padding:24px;color:#334155;">
            <p>Ada pesan baru masuk melalui form kontak website:</p>
            <table style="width:100%;border-collapse:collapse;margin:16px 0;">
                <tr>
                    <td style="padding:8px 0;color:#64748b;width:140px;">Nama</td>
                    <td style="padding:8px 0;font-weight:600;">{{ $contactMessage->name }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0;color:#64748b;">Email</td>
                    <td style="padding:8px 0;font-weight:600;">{{ $contactMessage->email }}</td>
                </tr>
                <tr>
                    <td style="padding:8px 0;color:#64748b;">Kebutuhan</td>
                    <td style="padding:8px 0;font-weight:600;">{{ $contactMessage->service_needed ?: '-' }}</td>
                </tr>
            </table>
            <div style="background:#f1f5f9;border-radius:8px;padding:16px;white-space:pre-wrap;">{{ $contactMessage->message }}</div>
            <p style="margin-top:24px;">
                <a href="{{ route('admin.messages.show', $contactMessage) }}" style="background:#d89319;color:#0a111f;padding:12px 20px;border-radius:8px;text-decoration:none;font-weight:600;display:inline-block;">
                    Lihat di Admin Panel
                </a>
            </p>
        </div>
    </div>
</body>
</html>
