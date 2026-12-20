<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Lead Baru {{ $leadCode }} - Siger Rooter</title>
</head>
<body style="margin:0;padding:24px;background:#F2EFE8;color:#253026;font-family:Arial,sans-serif;line-height:1.6;">
    <div style="max-width:560px;margin:0 auto;background:#FFFFFF;border:1px solid #E3DDD0;border-radius:10px;padding:24px;">
        <p style="margin:0 0 8px;font-size:12px;font-weight:700;color:#8F3D20;text-transform:uppercase;">Lead Baru Masuk · {{ $leadCode }}</p>
        <h1 style="margin:0 0 16px;font-size:20px;line-height:1.3;color:#253026;">Permintaan Konsultasi dari {{ $lead->customer_name }}</h1>

        <table style="width:100%;border-collapse:collapse;font-size:14px;margin-bottom:20px;">
            <tr>
                <td style="padding:8px 0;border-bottom:1px solid #E3DDD0;color:#4A554B;width:150px;">Nama</td>
                <td style="padding:8px 0;border-bottom:1px solid #E3DDD0;font-weight:600;">{{ $lead->customer_name }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;border-bottom:1px solid #E3DDD0;color:#4A554B;">Nomor WA/HP</td>
                <td style="padding:8px 0;border-bottom:1px solid #E3DDD0;font-weight:600;">{{ $lead->customer_phone }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;border-bottom:1px solid #E3DDD0;color:#4A554B;">Area / Lokasi</td>
                <td style="padding:8px 0;border-bottom:1px solid #E3DDD0;font-weight:600;">{{ $lead->area }}</td>
            </tr>
            <tr>
                <td style="padding:8px 0;border-bottom:1px solid #E3DDD0;color:#4A554B;">Jenis Kendala</td>
                <td style="padding:8px 0;border-bottom:1px solid #E3DDD0;font-weight:600;">{{ $lead->problem_type }}</td>
            </tr>
            @if ($lead->problem_notes)
                <tr>
                    <td style="padding:8px 0;border-bottom:1px solid #E3DDD0;color:#4A554B;vertical-align:top;">Catatan</td>
                    <td style="padding:8px 0;border-bottom:1px solid #E3DDD0;">{{ $lead->problem_notes }}</td>
                </tr>
            @endif
            <tr>
                <td style="padding:8px 0;color:#4A554B;">Waktu Masuk</td>
                <td style="padding:8px 0;">{{ $lead->received_at?->locale('id')->translatedFormat('d M Y, H:i') }} WIB</td>
            </tr>
        </table>

        <p style="margin:0 0 12px;">
            <a href="{{ route('admin.leads.index') }}" style="display:inline-block;padding:10px 18px;background:#9B4426;color:#FFFFFF;text-decoration:none;border-radius:8px;font-size:14px;font-weight:600;">
                Buka Lead Tracker Admin
            </a>
        </p>
        <p style="margin:0;font-size:12px;color:#4A554B;">
            Notifikasi otomatis Siger Rooter dari formulir {{ $lead->source_page ?? '/kontak' }}.
        </p>
    </div>
</body>
</html>
