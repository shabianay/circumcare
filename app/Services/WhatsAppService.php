<?php

namespace App\Services;

use App\Models\Appointment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    private string $token;
    private string $url;

    public function __construct()
    {
        $this->token = config('services.fonnte.token') ?? '';
        $this->url   = config('services.fonnte.url') ?? 'https://api.fonnte.com/send';
    }

    public function sendBookingConfirmation(Appointment $appointment): void
    {
        $patient = $appointment->patient;
        $doctor  = $appointment->doctor;
        $branch  = $appointment->branch;

        $message = "✅ *Booking Berhasil - CircumCare*\n\n"
            . "Halo *{$patient->parent_name}*,\n\n"
            . "Booking appointment sunat telah diterima.\n\n"
            . "📋 *Detail Appointment:*\n"
            . "• No. Booking : *{$appointment->booking_code}*\n"
            . "• Nama Anak  : {$patient->patient_name}\n"
            . "• Dokter     : {$doctor->name}\n"
            . "• Cabang     : {$branch->name}\n"
            . "• Tanggal    : " . $appointment->appointment_date->translatedFormat('l, d F Y') . "\n"
            . "• Jam        : " . substr($appointment->appointment_time, 0, 5) . " WIB\n"
            . "• No. Antrian: #{$appointment->queue_number}\n"
            . "• Metode     : {$appointment->method_label}\n\n"
            . "💳 *Pembayaran DP:*\n"
            . "• Total DP (30%): Rp " . number_format($appointment->dp_amount, 0, ',', '.') . "\n"
            . "• Status: Menunggu pembayaran\n\n"
            . "Harap datang 15 menit sebelum jadwal.\n"
            . "Informasi lebih lanjut: 0800-1234-5678\n\n"
            . "_CircumCare – Klinik Sunat Modern_";

        $this->send($patient->whatsapp, $message);
    }

    public function sendReminderH1(Appointment $appointment): void
    {
        $patient = $appointment->patient;
        $message = "⏰ *Reminder Besok - CircumCare*\n\n"
            . "Halo *{$patient->parent_name}*,\n\n"
            . "Mengingatkan appointment sunat *{$patient->patient_name}* besok:\n\n"
            . "📅 " . $appointment->appointment_date->translatedFormat('l, d F Y') . "\n"
            . "🕐 " . substr($appointment->appointment_time, 0, 5) . " WIB\n"
            . "📍 " . $appointment->branch->name . "\n\n"
            . "📝 *Persiapan Sebelum Sunat:*\n"
            . "• Istirahat cukup malam ini\n"
            . "• Tidak makan berat 4 jam sebelum tindakan\n"
            . "• Mandi bersih pagi hari\n"
            . "• Kenakan pakaian longgar\n"
            . "• Bawa kartu identitas orang tua\n\n"
            . "Sampai jumpa besok! 😊";

        $this->send($patient->whatsapp, $message);
    }

    public function sendPaymentConfirmation(Appointment $appointment): void
    {
        $patient = $appointment->patient;
        $message = "💚 *Pembayaran Dikonfirmasi - CircumCare*\n\n"
            . "Halo *{$patient->parent_name}*,\n\n"
            . "DP untuk booking *{$appointment->booking_code}* telah diterima.\n"
            . "Appointment Anda sudah *TERKONFIRMASI*.\n\n"
            . "Terima kasih dan sampai jumpa! 👋";

        $this->send($patient->whatsapp, $message);
    }

    public function sendAfterCareInstructions(Appointment $appointment): void
    {
        $patient = $appointment->patient;
        $message = "🌿 *Instruksi Perawatan Pasca Sunat - CircumCare*\n\n"
            . "Halo *{$patient->parent_name}*,\n\n"
            . "Tindakan sunat *{$patient->patient_name}* telah selesai. 🎉\n\n"
            . "📋 *Panduan Perawatan:*\n"
            . "• Jaga luka tetap bersih dan kering\n"
            . "• Ganti perban sesuai petunjuk dokter\n"
            . "• Minum obat yang diberikan tepat waktu\n"
            . "• Hindari aktivitas berat 1 minggu\n"
            . "• Kenakan celana longgar\n\n"
            . "🗓️ *Jadwal Kontrol:* 7 hari setelah tindakan\n\n"
            . "Hubungi kami jika ada keluhan:\n"
            . "📞 0800-1234-5678\n\n"
            . "_CircumCare – Selalu Ada untuk Kesehatan Si Kecil_";

        $this->send($patient->whatsapp, $message);
    }

    public function sendRescheduleNotification(Appointment $appointment): void
    {
        $patient = $appointment->patient;
        $message = "🔄 *Jadwal Diubah - CircumCare*\n\n"
            . "Halo *{$patient->parent_name}*,\n\n"
            . "Jadwal appointment *{$appointment->booking_code}* telah diubah menjadi:\n\n"
            . "📅 " . $appointment->appointment_date->translatedFormat('l, d F Y') . "\n"
            . "🕐 " . substr($appointment->appointment_time, 0, 5) . " WIB\n\n"
            . "Hubungi kami jika ada pertanyaan: 0800-1234-5678";

        $this->send($patient->whatsapp, $message);
    }

    public function sendCancellationNotification(Appointment $appointment): void
    {
        $patient = $appointment->patient;
        $message = "❌ *Booking Dibatalkan - CircumCare*\n\n"
            . "Halo *{$patient->parent_name}*,\n\n"
            . "Booking *{$appointment->booking_code}* telah dibatalkan.\n\n"
            . "Jika ada pertanyaan, hubungi kami:\n"
            . "📞 0800-1234-5678\n\n"
            . "_CircumCare – Klinik Sunat Modern_";

        $this->send($patient->whatsapp, $message);
    }

    private function send(string $phone, string $message): void
    {
        // Jika token belum diset, log saja (mode development)
        if (empty($this->token)) {
            Log::info("WA [{$phone}]: {$message}");
            return;
        }

        try {
            Http::withHeaders(['Authorization' => $this->token])
                ->post($this->url, [
                    'target'  => $phone,
                    'message' => $message,
                ]);
        } catch (\Exception $e) {
            Log::error("WhatsApp send failed: " . $e->getMessage());
        }
    }
}
