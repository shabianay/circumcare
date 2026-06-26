<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Appointment;
use App\Services\WhatsAppService;

class SendAppointmentReminders extends Command
{
    protected $signature   = 'appointments:send-reminders';
    protected $description = 'Kirim reminder WhatsApp H-1 sebelum appointment';

    public function handle(WhatsAppService $whatsapp): void
    {
        $tomorrow = now()->addDay()->format('Y-m-d');

        $appointments = Appointment::with(['patient', 'doctor', 'branch'])
            ->where('appointment_date', $tomorrow)
            ->whereIn('status', ['pending', 'confirmed'])
            ->get();

        if ($appointments->isEmpty()) {
            $this->info('Tidak ada appointment besok.');
            return;
        }

        $this->info("Mengirim reminder ke {$appointments->count()} pasien...");

        foreach ($appointments as $apt) {
            $whatsapp->sendReminderH1($apt);
            $this->line("✓ Terkirim ke {$apt->patient->parent_name} ({$apt->patient->whatsapp})");
        }

        $this->info('Selesai!');
    }
}
