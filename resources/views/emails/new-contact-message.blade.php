<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan baru dari {{ $contactMessage->name }}</title>
</head>
<body style="margin:0;padding:0;background:#f2f4f8;font-family:'Plus Jakarta Sans','Segoe UI',Arial,sans-serif;color:#1b2645;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f2f4f8;padding:28px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #dde2ec;">
                    <tr>
                        <td style="height:8px;background:#d89319;background-image:repeating-linear-gradient(90deg,#d89319 0 18px,#203e7a 18px 22px,#59b0ba 22px 34px,#203e7a 34px 38px);font-size:0;line-height:0;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="background:#0e1a36;padding:28px 32px;">
                            <p style="margin:0 0 6px;color:#f2b84b;font-size:13px;font-weight:700;">Formulir kontak website</p>
                            <h1 style="margin:0;color:#ffffff;font-size:24px;line-height:1.25;">{{ $contactMessage->name }} ingin berdiskusi{{ $contactMessage->service_needed ? ' tentang ' . $contactMessage->service_needed : '' }}</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px 8px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:14px;">
                                <tr>
                                    <td style="padding:8px 0;color:#5b6784;width:130px;border-bottom:1px solid #e9edf4;">Nama</td>
                                    <td style="padding:8px 0;font-weight:700;border-bottom:1px solid #e9edf4;">{{ $contactMessage->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;color:#5b6784;border-bottom:1px solid #e9edf4;">Email</td>
                                    <td style="padding:8px 0;font-weight:700;border-bottom:1px solid #e9edf4;"><a href="mailto:{{ $contactMessage->email }}" style="color:#203e7a;">{{ $contactMessage->email }}</a></td>
                                </tr>
                                <tr>
                                    <td style="padding:8px 0;color:#5b6784;">Kebutuhan</td>
                                    <td style="padding:8px 0;font-weight:700;">{{ $contactMessage->service_needed ?: 'Belum ditentukan' }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:16px 32px 8px;">
                            <div style="background:#f2f4f8;border-left:4px solid #d89319;border-radius:8px;padding:18px 20px;font-size:15px;line-height:1.65;white-space:pre-wrap;">{{ $contactMessage->message }}</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:20px 32px 32px;">
                            <a href="mailto:{{ $contactMessage->email }}" style="display:inline-block;background:#d89319;color:#0e1a36;padding:13px 22px;border-radius:999px;text-decoration:none;font-weight:700;font-size:14px;margin:0 8px 8px 0;">Balas {{ Str::of($contactMessage->name)->explode(' ')->first() }}</a>
                            <a href="{{ route('admin.messages.show', $contactMessage) }}" style="display:inline-block;background:#ffffff;color:#203e7a;padding:12px 21px;border-radius:999px;text-decoration:none;font-weight:700;font-size:14px;border:1.5px solid #dde2ec;">Buka di panel admin</a>
                        </td>
                    </tr>
                </table>
                <p style="margin:16px 0 0;font-size:12px;color:#5b6784;">Email otomatis dari website PT Main Epic Global.</p>
            </td>
        </tr>
    </table>
</body>
</html>
