<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\Payment;
use Illuminate\Support\Facades\Log;


class MidtransService
{
    public function __construct()
    {
        \Midtrans\Config::$serverKey    = config('services.midtrans.server_key');
        \Midtrans\Config::$clientKey    = config('services.midtrans.client_key');
        \Midtrans\Config::$isProduction = filter_var(config('services.midtrans.is_production', false), FILTER_VALIDATE_BOOLEAN);
        \Midtrans\Config::$isSanitized  = true;
        \Midtrans\Config::$is3ds        = true;
    }

    public function createSnapToken(Appointment $appointment): array
    {
        try {
            \Midtrans\Config::$serverKey    = config('services.midtrans.server_key');
            \Midtrans\Config::$clientKey    = config('services.midtrans.client_key');
            \Midtrans\Config::$isProduction = config('services.midtrans.is_production', false);
            \Midtrans\Config::$isSanitized  = true;
            \Midtrans\Config::$is3ds        = true;

            $patient  = $appointment->patient;
            $dpAmount = (int) round($appointment->dp_amount);

            // Cek apakah sudah ada payment record dengan order_id sebelumnya
            $existingPayment = $appointment->payment;

            // Kalau belum ada payment, atau order sebelumnya gagal/expired, buat order_id baru dengan suffix
            if (!$existingPayment || in_array($existingPayment->status, ['failed', 'expired', 'pending'])) {
                $orderId = 'ORDER-' . $appointment->booking_code . '-' . time();
            } else {
                $orderId = $existingPayment->order_id;
            }

            $params = [
                'transaction_details' => [
                    'order_id'     => $orderId,
                    'gross_amount' => $dpAmount,
                ],
                'customer_details' => [
                    'first_name' => $patient->parent_name,
                    'phone'      => $patient->whatsapp,
                    'email'      => $patient->email ?: 'noreply@circumcare.id',
                ],
                'item_details' => [
                    [
                        'id'       => $appointment->method,
                        'price'    => $dpAmount,
                        'quantity' => 1,
                        'name'     => 'DP Sunat ' . $appointment->method_label,
                    ],
                ],
                'callbacks' => [
                    'finish' => route('booking.success', $appointment->booking_code),
                ],
            ];

            $snapToken = \Midtrans\Snap::getSnapToken($params);

            Payment::updateOrCreate(
                ['appointment_id' => $appointment->id],
                [
                    'order_id' => $orderId,
                    'amount'   => $dpAmount,
                    'status'   => 'pending',
                ]
            );

            Log::info('Snap token berhasil: ' . $snapToken . ' untuk ' . $orderId);

            return [
                'success'    => true,
                'snap_token' => $snapToken,
                'order_id'   => $orderId,
            ];
        } catch (\Exception $e) {
            Log::error('Midtrans createSnapToken error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function handleNotification(): array
    {
        try {
            $notif  = new \Midtrans\Notification();
            $status = $notif->transaction_status;
            $fraud  = $notif->fraud_status;

            $paymentStatus = match (true) {
                $status === 'capture' && $fraud === 'accept' => 'paid',
                $status === 'settlement'                     => 'paid',
                $status === 'pending'                        => 'pending',
                in_array($status, ['deny', 'cancel', 'failure']) => 'failed',
                $status === 'expire'                         => 'expired',
                default                                      => 'pending',
            };

            return [
                'success'        => true,
                'order_id'       => $notif->order_id,
                'transaction_id' => $notif->transaction_id,
                'status'         => $paymentStatus,
                'payment_type'   => $notif->payment_type,
                'gross_amount'   => $notif->gross_amount,
            ];
        } catch (\Exception $e) {
            Log::error('Midtrans notification error: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    public function getStatus(string $orderId): array
    {
        try {
            \Midtrans\Config::$serverKey    = config('services.midtrans.server_key');
            \Midtrans\Config::$clientKey    = config('services.midtrans.client_key');
            \Midtrans\Config::$isProduction = config('services.midtrans.is_production', false);
            \Midtrans\Config::$isSanitized  = true;
            \Midtrans\Config::$is3ds        = true;

            $status = \Midtrans\Transaction::status($orderId);

            $transactionStatus = $status->transaction_status ?? null;
            $fraudStatus       = $status->fraud_status ?? null;

            $paymentStatus = match (true) {
                $transactionStatus === 'capture' && $fraudStatus === 'accept' => 'paid',
                $transactionStatus === 'settlement' => 'paid',
                $transactionStatus === 'pending'    => 'pending',
                in_array($transactionStatus, ['deny', 'cancel', 'failure']) => 'failed',
                $transactionStatus === 'expire'     => 'expired',
                default => 'pending',
            };

            return [
                'success'        => true,
                'status'         => $paymentStatus,
                'transaction_id' => $status->transaction_id ?? null,
                'payment_type'   => $status->payment_type ?? null,
                'raw'            => $status,
            ];
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::warning('Midtrans getStatus error for ' . $orderId . ': ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
