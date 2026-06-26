<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Panduan Perawatan Pasca Sunat</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; line-height: 1.6; color: #333; padding: 30px; }
        h1 { font-size: 22px; color: #0d7a5f; margin-bottom: 5px; }
        .header { border-bottom: 3px solid #0d7a5f; padding-bottom: 15px; margin-bottom: 25px; }
        .header p { font-size: 11px; color: #666; margin: 2px 0; }
        h2 { font-size: 16px; color: #0d7a5f; margin-top: 25px; margin-bottom: 10px; border-left: 4px solid #0d7a5f; padding-left: 10px; }
        ul { padding-left: 20px; margin: 5px 0; }
        li { margin-bottom: 6px; }
        .danger { background: #fef2f2; border: 1px solid #fecaca; border-radius: 8px; padding: 12px; margin-top: 10px; }
        .danger li { color: #dc2626; }
        .footer { border-top: 1px solid #ddd; padding-top: 15px; margin-top: 30px; text-align: center; font-size: 10px; color: #999; }
        .info { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 12px; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🌿 Panduan Perawatan Pasca Sunat</h1>
        <p><strong>Pasien:</strong> {{ $appointment->patient->patient_name }}</p>
        <p><strong>Tanggal Tindakan:</strong> {{ $appointment->appointment_date->translatedFormat('d F Y') }}</p>
        <p><strong>Dokter:</strong> {{ $appointment->doctor->name }}</p>
        <p><strong>Cabang:</strong> {{ $appointment->branch->name }}</p>
        <p><strong>No. Booking:</strong> {{ $appointment->booking_code }}</p>
    </div>

    <h2>1. Perawatan Luka</h2>
    <ul>
        <li>Jaga luka tetap bersih dan kering selama 24 jam pertama.</li>
        <li>Setelah 24 jam, luka boleh dibasuh dengan air bersih, lalu dikeringkan dengan cara ditepuk (jangan digosok).</li>
        <li>Ganti perban setiap kali basah atau kotor, minimal 1-2 kali sehari.</li>
        <li>Oleskan salep antibiotik yang diberikan dokter setiap kali mengganti perban.</li>
    </ul>

    <h2>2. Obat &amp; Nutrisi</h2>
    <ul>
        <li>Minum obat pereda nyeri tepat waktu sesuai resep dokter.</li>
        <li>Jika diberikan antibiotik, habiskan meskipun luka sudah sembuh.</li>
        <li>Perbanyak minum air putih dan konsumsi makanan bergizi tinggi protein.</li>
        <li>Hindari makanan pedas, asam, dan seafood selama 1 minggu.</li>
    </ul>

    <h2>3. Aktivitas Sehari-hari</h2>
    <ul>
        <li>Istirahat di rumah selama 2-3 hari setelah tindakan.</li>
        <li>Hindari aktivitas fisik berat, berlari, bersepeda selama 1 minggu.</li>
        <li>Kenakan celana longgar berbahan katun yang menyerap keringat.</li>
        <li>Anak boleh kembali ke sekolah setelah 3-5 hari.</li>
    </ul>

    <h2>4. Tanda Bahaya</h2>
    <div class="danger">
        <ul>
            <li>Pendarahan yang tidak berhenti setelah 10 menit ditekan.</li>
            <li>Bengkak berlebihan atau perubahan warna menjadi biru/kehitaman.</li>
            <li>Demam tinggi di atas 38&deg;C.</li>
            <li>Luka mengeluarkan nanah atau bau tidak sedap (tanda infeksi).</li>
            <li>Anak sulit buang air kecil atau tidak bisa pipis sama sekali.</li>
        </ul>
    </div>

    <h2>5. Jadwal Kontrol</h2>
    <div class="info">
        <p><strong>Kontrol ulang 7 hari setelah tindakan.</strong><br>Atau sesuai jadwal yang diberikan dokter saat tindakan.</p>
    </div>

    <div class="footer">
        <p>CircumCare – Klinik Sunat Modern<br>
        &copy; {{ date('Y') }} CircumCare. Dokumen ini bersifat informatif.</p>
    </div>
</body>
</html>
