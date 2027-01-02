<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Email — Lapis &amp; Seduh</title>
</head>
<body style="margin:0;padding:0;background-color:#ffffff;color:#171d1a;font-family:Arial,Helvetica,sans-serif;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" bgcolor="#ffffff" style="width:100%;border-collapse:collapse;background-color:#ffffff;">
        <tr>
            <td align="center" style="padding:12px;background-color:#ffffff;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="width:100%;max-width:600px;border:1px solid #d5dfd8;border-radius:16px;border-collapse:separate;overflow:hidden;background-color:#ffffff;">
                    <tr>
                        <td style="padding:22px 30px;background-color:#f5f8f5;border-bottom:1px solid #d5dfd8;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="width:100%;border-collapse:collapse;">
                                <tr>
                                    <td>
                                        <table role="presentation" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                                            <tr>
                                                <td align="center" valign="middle" width="44" height="44" style="width:44px;height:44px;border-radius:50%;background-color:#1f4800;color:#ffffff;font-size:23px;line-height:44px;text-align:center;">&#9749;</td>
                                                <td style="padding-left:12px;">
                                                    <strong style="display:block;color:#1f4800;font-size:21px;line-height:1.2;">Lapis &amp; Seduh</strong>
                                                    <span style="display:block;padding-top:3px;color:#424845;font-size:13px;line-height:1.3;">Kedai Minuman &amp; Dessert</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                    <td align="right" valign="middle" style="padding-left:12px;">
                                        <span style="display:inline-block;padding:8px 12px;border-radius:999px;background-color:#cfffaa;color:#0a2000;font-size:12px;font-weight:700;white-space:nowrap;">
                                            <span aria-hidden="true" style="padding-right:4px;">&#9993;</span>Verifikasi Akun
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:30px;">
                            <p style="margin:0 0 8px;color:#1f4800;font-size:14px;font-weight:700;line-height:1.5;">Halo, {{ $recipientName }}</p>
                            <h1 style="margin:0 0 14px;color:#171d1a;font-size:27px;font-weight:700;line-height:1.25;">Verifikasi Alamat Email Kamu</h1>
                            <p style="margin:0 0 24px;color:#424845;font-size:15px;line-height:1.65;">
                                Terima kasih telah bergabung dengan <strong style="color:#171d1a;">Lapis &amp; Seduh</strong>.
                                Konfirmasi alamat email
                                <a href="mailto:{{ $recipientEmail }}" style="color:#1769d2;font-weight:700;text-decoration:none;">{{ $recipientEmail }}</a>
                                untuk mengaktifkan akun Member Seduh dan mulai memesan.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="width:100%;border-collapse:collapse;">
                                <tr>
                                    <td align="center" bgcolor="#1f4800" style="border-radius:999px;background-color:#1f4800;">
                                        <a href="{{ $verificationUrl }}" style="display:block;padding:15px 20px;border-radius:999px;color:#ffffff;font-size:15px;font-weight:700;line-height:1.3;text-align:center;text-decoration:none;">
                                            <span aria-hidden="true" style="padding-right:7px;">&#10003;</span>Verifikasi Email Sekarang
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="width:100%;margin-top:22px;border:1px solid #d5dfd8;border-radius:14px;border-collapse:separate;background-color:#f7faf7;">
                                <tr>
                                    <td align="center" style="padding:22px 18px;">
                                        <p style="margin:0 0 13px;color:#424845;font-size:14px;line-height:1.5;">Atau masukkan kode verifikasi 6 digit berikut:</p>
                                        <div style="display:inline-block;padding:11px 20px;border:1px solid #d5dfd8;border-radius:10px;background-color:#ffffff;color:#1f4800;font-family:Consolas,'Courier New',monospace;font-size:28px;font-weight:700;letter-spacing:7px;line-height:1.3;">{{ $code }}</div>
                                        <p style="margin:13px 0 0;color:#424845;font-size:13px;line-height:1.55;">
                                            Kode berlaku selama <strong style="color:#171d1a;">5 menit</strong>. Jangan bagikan kode ini kepada siapa pun.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="width:100%;margin-top:18px;border:1px solid #d5dfd8;border-radius:12px;border-collapse:separate;background-color:#ffffff;">
                                <tr>
                                    <td valign="top" width="38" style="width:38px;padding:15px 0 15px 16px;color:#1f4800;font-size:20px;line-height:1.4;text-align:center;">&#9733;</td>
                                    <td style="padding:15px 16px 15px 10px;">
                                        <strong style="display:block;color:#171d1a;font-size:14px;line-height:1.4;">Keuntungan Akun Terverifikasi</strong>
                                        <p style="margin:5px 0 0;color:#424845;font-size:13px;line-height:1.55;">
                                            Pesan minuman dan dessert tanpa antre, pantau kode pengambilan, serta kumpulkan Poin Seduh untuk minuman gratis.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:22px 0 0;padding-top:17px;border-top:1px solid #d5dfd8;color:#626a65;font-size:13px;line-height:1.6;text-align:center;">
                                Jika kamu tidak merasa mendaftar di Lapis &amp; Seduh, abaikan email ini dengan aman.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:18px 24px;border-top:1px solid #d5dfd8;background-color:#f5f8f5;color:#424845;font-size:12px;line-height:1.7;text-align:center;">
                            <strong style="color:#171d1a;font-size:13px;">Lapis &amp; Seduh • Outlet Senopati</strong><br>
                            Jl. Senopati No. 42, Jakarta Selatan • Buka Setiap Hari 08:00–22:00 WIB<br>
                            <span style="color:#626a65;font-size:11px;">© 2026 Lapis &amp; Seduh · Email otomatis · Butuh bantuan?
                                <a href="mailto:halo@lapisseduh.id" style="color:#1769d2;text-decoration:underline;">halo@lapisseduh.id</a>
                            </span>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
