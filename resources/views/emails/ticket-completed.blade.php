<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Notifikasi Tiket Selesai</title>
</head>
<body style="margin:0; padding:0; background-color:#f4f6f9; font-family: Arial, Helvetica, sans-serif; color:#1f2937;">
  <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f4f6f9; padding:24px 12px;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" style="max-width:600px; width:100%; background:#ffffff; border-radius:12px; border:1px solid #e5e7eb; overflow:hidden;">
          <tr>
            <td style="background:#1e3a5f; padding:20px 24px; color:#ffffff;">
              <div style="font-size:12px; letter-spacing:0.06em; text-transform:uppercase; opacity:0.85;">Aplikasi Ticketing Helpdesk IT — DJKI</div>
              <div style="font-size:20px; font-weight:bold; margin-top:4px;">Tiket Anda Telah {{ $statusLabel }}</div>
            </td>
          </tr>
          <tr>
            <td style="padding:24px; font-size:14px; line-height:1.6;">
              <p style="margin-top:0;">Halo <strong>{{ $ticket->user?->nama ?? 'Pelapor' }}</strong>,</p>
              <p>Laporan kendala IT yang Anda ajukan telah selesai ditangani oleh tim Helpdesk IT dengan rincian sebagai berikut:</p>

              <table width="100%" cellpadding="8" cellspacing="0" style="border-collapse:collapse; margin:16px 0; font-size:13px; border:1px solid #e5e7eb;">
                <tr style="background:#f8fafc;">
                  <td style="width:38%; color:#64748b; border-bottom:1px solid #e5e7eb;">Nomor Tiket</td>
                  <td style="font-weight:bold; font-family:monospace; color:#1e3a5f; border-bottom:1px solid #e5e7eb;">{{ $ticket->ticket_number }}</td>
                </tr>
                <tr>
                  <td style="color:#64748b; border-bottom:1px solid #e5e7eb;">Aplikasi</td>
                  <td style="border-bottom:1px solid #e5e7eb;">{{ $ticket->app?->nama ?? '-' }}</td>
                </tr>
                <tr style="background:#f8fafc;">
                  <td style="color:#64748b; border-bottom:1px solid #e5e7eb;">Kategori Masalah</td>
                  <td style="border-bottom:1px solid #e5e7eb;">{{ $ticket->category?->nama ?? '-' }}</td>
                </tr>
                <tr>
                  <td style="color:#64748b; border-bottom:1px solid #e5e7eb;">Status Terkini</td>
                  <td style="font-weight:bold; color:#15803d; border-bottom:1px solid #e5e7eb;">{{ $statusLabel }}</td>
                </tr>
                <tr style="background:#f8fafc;">
                  <td style="color:#64748b; border-bottom:1px solid #e5e7eb;">Petugas / PIC</td>
                  <td style="border-bottom:1px solid #e5e7eb;">{{ $ticket->pic?->user?->nama ?? 'Tim Helpdesk IT' }}</td>
                </tr>
                @if(!empty($resolutionNote))
                <tr>
                  <td style="color:#64748b;">Catatan Penyelesaian</td>
                  <td>{{ $resolutionNote }}</td>
                </tr>
                @endif
              </table>

              <p>Anda dapat mengecek detail penanganan dan memberikan rating/ulasan layanan pada Portal Publik dengan memasukkan nomor tiket <strong>{{ $ticket->ticket_number }}</strong>:</p>

              <p style="text-align:center; margin:24px 0;">
                <a href="{{ url('/') }}" style="display:inline-block; background:#2563eb; color:#ffffff; text-decoration:none; font-weight:bold; padding:11px 22px; border-radius:8px; font-size:13.5px;">
                  Buka Portal Publik &amp; Cek Status
                </a>
              </p>

              <p style="font-size:12px; color:#64748b; margin-bottom:0;">
                Email ini dikirim secara otomatis oleh Sistem Helpdesk IT DJKI. Mohon tidak membalas email ini secara langsung.
              </p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
