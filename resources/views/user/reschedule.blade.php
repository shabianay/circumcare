@extends('layouts.user')
@section('title', 'Atur Ulang Jadwal')

@section('content')
<style>
    .form-input:focus {border-color:#0d7a5f;box-shadow:0 0 0 3px rgba(13,122,95,.1);}
    .time-slot {transition:all .2s ease;}
    .time-slot:hover:not(.disabled){transform:scale(1.05);}
</style>

<div class="max-w-3xl mx-auto p-6 bg-white rounded-xl shadow-sm">
    <h2 class="text-2xl font-bold mb-4 text-emerald-800">Atur Ulang Jadwal</h2>
    <p class="mb-6 text-gray-600">Silakan pilih dokter, tanggal, dan jam yang tersedia.</p>

    <form action="{{ route('user.appointment.reschedule', $appointment) }}" method="POST" x-data="rescheduleForm()">
        @csrf @method('PATCH')
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Dokter</label>
                <select name="doctor_id" x-model="doctorId" @change="loadSlots()" class="form-input w-full">
                    <option value="">-- Pilih Dokter --</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}" {{ $appointment->doctor_id == $doc->id ? 'selected' : '' }}>{{ $doc->name }} - {{ $doc->specialization }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal</label>
                <input type="date" name="date" x-model="date" @change="loadSlots()" class="form-input w-full" min="{{ now()->format('Y-m-d') }}" value="{{ $appointment->appointment_date->format('Y-m-d') }}" required>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Jam</label>
                <div class="grid grid-cols-4 gap-2 mt-2" x-show="slots.length">
                    <template x-for="slot in slots" :key="slot.time">
                        <button type="button"
                                :class="{'bg-emerald-100 text-emerald-700': selectedTime===slot.time, 'bg-gray-100 text-gray-600': selectedTime!==slot.time, 'opacity-50 cursor-not-allowed': !slot.available }"
                                class="time-slot rounded px-2 py-1 text-sm"
                                @click="if(slot.available){selectedTime=slot.time}" 
                                x-text="slot.time" 
                                :disabled="!slot.available"></button>
                    </template>
                </div>
                <input type="hidden" name="time" :value="selectedTime" required>
            </div>
        </div>
        <div class="mt-6 flex space-x-4">
            <a href="{{ route('user.dashboard') }}" class="inline-flex items-center justify-center px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">Batal</a>
            <button type="submit" class="inline-flex items-center justify-center px-4 py-2 border border-transparent rounded-md text-sm font-medium text-white bg-emerald-600 hover:bg-emerald-700" :disabled="!selectedTime">Simpan Perubahan</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
function rescheduleForm(){
    return {
        doctorId: '{{ $appointment->doctor_id }}',
        date: '{{ $appointment->appointment_date->format('Y-m-d') }}',
        selectedTime: '{{ substr($appointment->appointment_time,0,5) }}',
        slots: [],
        loadSlots(){
            if(!this.doctorId || !this.date) return;
            fetch(`/booking/slots?doctor_id=${this.doctorId}&date=${this.date}&branch_id={{ $appointment->branch_id }}`)
                .then(r=>r.json())
                .then(data=>{if(data.success){this.slots=data.slots;}else{this.slots=[];}}
                ).catch(()=>{this.slots=[];});
        },
        init(){
            this.loadSlots();
        }
    }
}
</script>
@endpush
@endsection