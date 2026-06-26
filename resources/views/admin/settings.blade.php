@extends('layouts.admin')
@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan Klinik')

@section('content')
<div class="max-w-2xl mx-auto">
    <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        @csrf @method('PUT')

        <div class="px-3 sm:px-6 py-2.5 sm:py-4 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <h4 class="font-bold text-xs sm:text-sm text-gray-700 flex items-center gap-2">
                <i class="fas fa-cog text-emerald-600"></i> Informasi Klinik
            </h4>
        </div>

        <div class="p-6 space-y-5">
            <div>
                <label class="form-label">Nama Klinik</label>
                <input type="text" name="clinic_name" class="form-input" value="{{ old('clinic_name', \App\Models\Setting::get('clinic_name')) }}" required>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" name="clinic_phone" class="form-input" value="{{ old('clinic_phone', \App\Models\Setting::get('clinic_phone')) }}">
                </div>
                <div>
                    <label class="form-label">Email</label>
                    <input type="email" name="clinic_email" class="form-input" value="{{ old('clinic_email', \App\Models\Setting::get('clinic_email')) }}">
                </div>
            </div>

            <div>
                <label class="form-label">Alamat</label>
                <textarea name="clinic_address" class="form-input" rows="2">{{ old('clinic_address', \App\Models\Setting::get('clinic_address')) }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="form-label">Nomor WhatsApp (dengan kode negara, tanpa +)</label>
                    <input type="text" name="clinic_whatsapp" class="form-input" value="{{ old('clinic_whatsapp', \App\Models\Setting::get('clinic_whatsapp')) }}">
                </div>
                <div>
                    <label class="form-label">Jam Operasional</label>
                    <input type="text" name="clinic_hours" class="form-input" value="{{ old('clinic_hours', \App\Models\Setting::get('clinic_hours')) }}">
                </div>
            </div>

            <div>
                <label class="form-label">Logo Klinik (webp/png/jpg, max 512KB)</label>
                <input type="file" name="clinic_logo" accept="image/*" class="form-input">
                @php $logo = \App\Models\Setting::get('clinic_logo', 'logo.webp'); @endphp
                <div class="mt-2">
                    <img src="{{ asset($logo) }}" alt="Logo" class="h-12 w-auto">
                </div>
            </div>
        </div>

        <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex justify-end">
            <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-2.5 rounded-lg font-semibold transition-all">
                <i class="fas fa-save"></i> Simpan Pengaturan
            </button>
        </div>
    </form>
</div>
@endsection
