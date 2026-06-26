<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password – CircumCare</title>
    {{-- Font Awesome 6 (Free) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
</head>

<body style="margin:0;padding:0;background-color:#f3f4f6;font-family:'DM Sans',Arial,sans-serif;">

    <div
        style="max-width:600px;margin:40px auto;background:white;border-radius:16px;overflow:hidden;box-shadow:0 4px 24px rgba(0,0,0,0.08);">

        {{-- Header --}}
        <div
            style="background:linear-gradient(135deg,#0d7a5f,#0a5e4a);padding:40px 32px;text-align:center;position:relative;overflow:hidden;">
            {{-- Decorative Elements --}}
            <div style="position:absolute;top:-40px;right:-40px;opacity:0.1;font-size:120px;color:white;">
                <i class="fas fa-lock"></i>
            </div>
            <div style="position:absolute;bottom:-30px;left:-30px;opacity:0.08;font-size:100px;color:white;">
                <i class="fas fa-shield-alt"></i>
            </div>

            <div style="position:relative;z-index:1;">
                <div
                    style="width:64px;height:64px;background:rgba(255,255,255,0.15);border-radius:16px;margin:0 auto 14px;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(4px);">
                    <i class="fas fa-stethoscope" style="font-size:28px;color:white;"></i>
                </div>
                <h1 style="color:white;margin:0;font-size:26px;font-weight:700;font-family:'DM Serif Display',serif;">
                    CircumCare</h1>
                <p style="color:rgba(255,255,255,0.8);margin:6px 0 0;font-size:14px;font-weight:400;">
                    <i class="fas fa-heartbeat" style="margin-right:6px;"></i> Klinik Sunat Modern & Terpercaya
                </p>
            </div>
        </div>

        {{-- Body --}}
        <div style="padding:40px 32px;">
            {{-- Greeting --}}
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:20px;">
                <div
                    style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,#0d7a5f,#0a5e4a);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="fas fa-user" style="color:white;font-size:18px;"></i>
                </div>
                <div>
                    <h2 style="color:#1f2937;font-size:20px;margin:0;font-weight:700;">Halo, {{ $user->name }}!</h2>
                    <p style="color:#6b7280;font-size:14px;margin:2px 0 0;">Kami menerima permintaan reset password</p>
                </div>
            </div>

            {{-- Main Message --}}
            <div
                style="background:#f9fafb;border-radius:12px;padding:20px 24px;margin-bottom:24px;border-left:4px solid #0d7a5f;">
                <p style="color:#374151;font-size:15px;line-height:1.7;margin:0;">
                    <i class="fas fa-info-circle" style="color:#0d7a5f;margin-right:8px;"></i>
                    Kami menerima permintaan untuk mereset password akun CircumCare Anda.
                    Klik tombol di bawah untuk membuat password baru.
                </p>
            </div>

            {{-- CTA Button --}}
            <div style="text-align:center;margin:32px 0;padding:8px;">
                <a href="{{ $resetUrl }}"
                    style="display:inline-flex;align-items:center;gap:10px;background:linear-gradient(135deg,#0d7a5f,#0a5e4a);color:white;text-decoration:none;padding:16px 40px;border-radius:12px;font-weight:600;font-size:16px;letter-spacing:0.3px;box-shadow:0 4px 16px rgba(13,122,95,0.3);transition:all 0.3s ease;">
                    <i class="fas fa-key" style="font-size:18px;"></i>
                    Reset Password Saya
                    <i class="fas fa-arrow-right" style="font-size:14px;"></i>
                </a>
            </div>

            {{-- URL Fallback --}}
            <div
                style="background:#f3f4f6;border-radius:10px;padding:16px 20px;margin:24px 0;border:1px dashed #d1d5db;">
                <p style="color:#6b7280;font-size:12px;margin:0 0 8px;display:flex;align-items:center;gap:6px;">
                    <i class="fas fa-link" style="color:#0d7a5f;"></i>
                    Jika tombol di atas tidak berfungsi, copy dan paste URL ini ke browser:
                </p>
                <p
                    style="color:#0d7a5f;font-size:12px;word-break:break-all;margin:0;font-family:monospace;background:white;padding:8px 12px;border-radius:6px;">
                    {{ $resetUrl }}
                </p>
            </div>

            {{-- Warning / Important Info --}}
            <div
                style="border-left:4px solid #f59e0b;padding:16px 20px;background:#fffbeb;border-radius:0 10px 10px 0;margin:24px 0;">
                <p
                    style="color:#92400e;font-size:13px;margin:0;line-height:1.6;display:flex;align-items:flex-start;gap:10px;">
                    <i class="fas fa-exclamation-triangle" style="color:#d97706;font-size:16px;margin-top:2px;"></i>
                    <span>
                        <strong>Perhatian:</strong> Link ini hanya berlaku selama <strong>60 menit</strong>.
                        Jika Anda tidak meminta reset password, abaikan email ini — akun Anda tetap aman.
                    </span>
                </p>
            </div>

            {{-- Security Tips --}}
            <div
                style="background:#ecfdf5;border-radius:10px;padding:16px 20px;margin:24px 0;border:1px solid #a7f3d0;">
                <p
                    style="color:#065f46;font-size:13px;margin:0;line-height:1.6;display:flex;align-items:flex-start;gap:10px;">
                    <i class="fas fa-shield-alt" style="color:#0d7a5f;font-size:16px;margin-top:2px;"></i>
                    <span>
                        <strong>Tips Keamanan:</strong> Gunakan password yang kuat dengan kombinasi huruf besar, huruf
                        kecil, angka, dan simbol. Jangan gunakan password yang sama untuk akun lain.
                    </span>
                </p>
            </div>

            {{-- Closing --}}
            <div style="margin-top:32px;padding-top:24px;border-top:1px solid #e5e7eb;">
                <p style="color:#6b7280;font-size:14px;margin:0;line-height:1.7;">
                    Salam hangat,<br>
                    <strong style="color:#0d7a5f;font-size:15px;">
                        <i class="fas fa-heart" style="color:#0d7a5f;font-size:12px;"></i> Tim CircumCare
                    </strong>
                </p>
            </div>
        </div>

        {{-- Footer --}}
        <div style="background:#f9fafb;padding:24px 32px;text-align:center;border-top:1px solid #e5e7eb;">
            <div style="display:flex;justify-content:center;gap:16px;margin-bottom:12px;">
                <a href="#" style="color:#9ca3af;font-size:18px;transition:color 0.3s;">
                    <i class="fab fa-facebook"></i>
                </a>
                <a href="#" style="color:#9ca3af;font-size:18px;transition:color 0.3s;">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="#" style="color:#9ca3af;font-size:18px;transition:color 0.3s;">
                    <i class="fab fa-twitter"></i>
                </a>
                <a href="#" style="color:#9ca3af;font-size:18px;transition:color 0.3s;">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>
            <p style="color:#9ca3af;font-size:12px;margin:0;line-height:1.6;">
                <i class="far fa-copyright"></i> {{ date('Y') }} CircumCare. Semua hak dilindungi.<br>
                <span style="font-size:11px;color:#b0b8c1;">Email ini dikirim otomatis, mohon tidak membalas.</span>
            </p>
        </div>
    </div>

</body>

</html>
