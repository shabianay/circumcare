<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekam Medis - CircumCare</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; line-height: 1.5; color: #333; padding: 25px; }
        h1 { font-size: 20px; color: #0d7a5f; margin-bottom: 5px; }
        .header { border-bottom: 3px solid #0d7a5f; padding-bottom: 12px; margin-bottom: 20px; }
        .header p { font-size: 10px; color: #666; margin: 2px 0; }
        h2 { font-size: 14px; color: #0d7a5f; margin: 18px 0 8px 0; border-left: 3px solid #0d7a5f; padding-left: 8px; }
        table { width: 100%; border-collapse: collapse; margin: 10px 0; font-size: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #e6f7f2; color: #0d7a5f; font-size: 10px; }
        .patient-info { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px; margin: 10px 0; }
        .footer { border-top: 1px solid #ddd; padding-top: 10px; margin-top: 25px; text-align: center; font-size: 9px; color: #999; }
    </style>
</head>
<body>
    <div class="header">
        <h1>🌿 Rekam Medis CircumCare</h1>
        <p><strong>Nama Orang Tua:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>No. HP:</strong> {{ $user->phone ?? '-' }}</p>
        <p><strong>Tanggal Cetak:</strong> {{ now()->translatedFormat('d F Y') }}</p>
    </div>

    @php $grouped = $appointments->groupBy(fn($a) => $a->patient->patient_name); @endphp

    @foreach($grouped as $patientName => $patientAppts)
        @php $patient = $patientAppts->first()->patient; @endphp
        <h2>{{ $patientName }}</h2>
        <div class="patient-info">
            <p><strong>Nama Lengkap:</strong> {{ $patient->patient_name }}</p>
            <p><strong>Tanggal Lahir:</strong> {{ $patient->birth_date ? \Carbon\Carbon::parse($patient->birth_date)->translatedFormat('d F Y') : '-' }}</p>
            <p><strong>Berat Badan:</strong> {{ $patient->weight ? $patient->weight . ' kg' : '-' }}</p>
            <p><strong>Riwayat Alergi:</strong> {{ $patient->allergy_history ?: '-' }}</p>
            <p><strong>Riwayat Penyakit:</strong> {{ $patient->disease_history ?: '-' }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Booking</th>
                    <th>Dokter</th>
                    <th>Cabang</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Catatan Medis</th>
                </tr>
            </thead>
            <tbody>
                @foreach($patientAppts as $apt)
                <tr>
                    <td>{{ $apt->appointment_date->translatedFormat('d/m/Y') }}</td>
                    <td>{{ $apt->booking_code }}</td>
                    <td>{{ $apt->doctor?->name ?? '-' }}</td>
                    <td>{{ $apt->branch?->name ?? '-' }}</td>
                    <td>{{ $apt->method_label }}</td>
                    <td>{{ ucfirst($apt->status) }}</td>
                    <td>{{ $apt->medical_notes ?: '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

    @if($grouped->isEmpty())
        <p style="text-align:center;color:#999;padding:40px 0;">Belum ada riwayat medis.</p>
    @endif

    <div class="footer">
        <p>CircumCare – Klinik Sunat Modern<br>
        &copy; {{ date('Y') }} CircumCare. Dokumen ini bersifat rahasia dan informatif.</p>
    </div>
</body>
</html>
