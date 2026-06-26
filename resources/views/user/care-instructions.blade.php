@extends('layouts.user')
@section('title', 'Panduan Perawatan Pasca Sunat')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="mb-4">
        <a href="{{ route('user.appointment.detail', $appointment) }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-emerald transition-colors">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="bg-gradient-to-r from-emerald-600 to-emerald-800 rounded-2xl p-8 text-white">
        <div class="text-5xl mb-4">🌿</div>
        <h1 class="text-3xl font-bold mb-2">Panduan Perawatan Pasca Sunat</h1>
        <p class="text-emerald-100">Untuk <strong>{{ $appointment->patient->patient_name }}</strong>
            &middot; {{ $appointment->appointment_date->translatedFormat('d F Y') }}
            &middot; {{ $appointment->doctor->name }}</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 space-y-8">

            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 text-sm font-bold">1</span>
                    Perawatan Luka
                </h2>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Jaga luka tetap bersih dan kering selama 24 jam pertama.</li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Setelah 24 jam, luka boleh dibasuh dengan air bersih, lalu dikeringkan dengan handuk bersih dengan cara ditepuk (jangan digosok).</li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Ganti perban setiap kali basah atau kotor, atau minimal 1-2 kali sehari.</li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Oleskan salep antibiotik yang diberikan dokter setiap kali mengganti perban.</li>
                </ul>
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 text-sm font-bold">2</span>
                    Obat & Nutrisi
                </h2>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Minum obat pereda nyeri tepat waktu sesuai resep dokter.</li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Jika diberikan antibiotik, habiskan meskipun luka sudah sembuh.</li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Perbanyak minum air putih dan konsumsi makanan bergizi tinggi protein (telur, ikan, ayam).</li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Hindari makanan pedas, asam, dan seafood selama 1 minggu untuk mengurangi risiko alergi.</li>
                </ul>
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 text-sm font-bold">3</span>
                    Aktivitas Sehari-hari
                </h2>
                <ul class="space-y-3 text-gray-700">
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Istirahat di rumah selama 2-3 hari setelah tindakan.</li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Hindari aktivitas fisik berat, berlari, bersepeda, atau olahraga selama 1 minggu.</li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Kenakan celana longgar berbahan katun yang menyerap keringat.</li>
                    <li class="flex items-start gap-3"><i class="fas fa-check-circle text-emerald-500 mt-1"></i> Anak boleh kembali ke sekolah setelah 3-5 hari (konsultasikan dengan dokter).</li>
                </ul>
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 text-sm font-bold">4</span>
                    Tanda Bahaya (Segera Hubungi Dokter)
                </h2>
                <div class="bg-red-50 border border-red-200 rounded-xl p-5">
                    <ul class="space-y-3 text-red-700">
                        <li class="flex items-start gap-3"><i class="fas fa-exclamation-triangle text-red-500 mt-1"></i> Pendarahan yang tidak berhenti setelah 10 menit ditekan.</li>
                        <li class="flex items-start gap-3"><i class="fas fa-exclamation-triangle text-red-500 mt-1"></i> Bengkak berlebihan atau perubahan warna menjadi biru/kehitaman.</li>
                        <li class="flex items-start gap-3"><i class="fas fa-exclamation-triangle text-red-500 mt-1"></i> Demam tinggi di atas 38&deg;C.</li>
                        <li class="flex items-start gap-3"><i class="fas fa-exclamation-triangle text-red-500 mt-1"></i> Luka mengeluarkan nanah atau bau tidak sedap (tanda infeksi).</li>
                        <li class="flex items-start gap-3"><i class="fas fa-exclamation-triangle text-red-500 mt-1"></i> Anak sulit buang air kecil atau tidak bisa pipis sama sekali.</li>
                    </ul>
                </div>
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 text-sm font-bold">5</span>
                    Jadwal Kontrol
                </h2>
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
                    <div class="flex items-center gap-4 flex-wrap">
                        <div class="text-4xl">📅</div>
                        <div>
                            <p class="font-semibold text-blue-800">Kontrol ulang <strong>7 hari</strong> setelah tindakan</p>
                            <p class="text-sm text-blue-600">Atau sesuai jadwal yang diberikan dokter saat tindakan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tombol Aksi --}}
    <div class="flex flex-wrap gap-3 justify-center pb-8">
        <a href="{{ route('user.appointment.care-instructions.download', $appointment) }}"
           class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-lg hover:shadow-xl">
            <i class="fas fa-file-pdf"></i> Download Panduan (PDF)
        </a>
        <a href="https://wa.me/628001234567"
           target="_blank"
           class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-lg hover:shadow-xl">
            <i class="fab fa-whatsapp"></i> Hubungi Klinik
        </a>
    </div>
</div>
@endsection
