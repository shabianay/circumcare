@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-blue-50 to-white flex items-center">
        <div class="container mx-auto px-6 py-16">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden md:flex">
                <div class="md:w-1/2 p-10 bg-gradient-to-r from-blue-600 to-indigo-600 text-white">
                    <h1 class="text-4xl font-extrabold mb-4">Buat Janji dengan Mudah</h1>
                    <p class="mb-6 text-blue-100">Pilih dokter, tentukan waktu, dan selesaikan pembayaran dengan cepat.</p>
                    <ul class="space-y-3 text-blue-100 mb-8">
                        <li>• Pilihan dokter spesialis</li>
                        <li>• Slot yang transparan</li>
                        <li>• Pembayaran aman dan cepat</li>
                    </ul>
                    <a href="{{ route('login') }}"
                        class="inline-block bg-white text-blue-700 font-semibold py-3 px-6 rounded-lg shadow">Masuk untuk
                        Booking</a>
                </div>
                <div class="md:w-1/2 p-10">
                    <div class="mb-6">
                        <img src="/images/doctor-illustration.svg" alt="Doctor illustration"
                            class="w-full h-64 object-cover rounded">
                    </div>
                    <div class="text-center text-gray-600">
                        <p class="mb-2">Anda akan diarahkan ke halaman login dalam <span id="countdown">3</span> detik...
                        </p>
                        <p class="text-sm">Atau klik tombol "Masuk untuk Booking" untuk segera melanjutkan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            var seconds = 3;
            var el = document.getElementById('countdown');
            var iv = setInterval(function() {
                seconds -= 1;
                if (el) el.textContent = seconds;
                if (seconds <= 0) {
                    clearInterval(iv);
                    window.location.href = "{{ route('login') }}";
                }
            }, 1000);
        })();
    </script>
@endsection
