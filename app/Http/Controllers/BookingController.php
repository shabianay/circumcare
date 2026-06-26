<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Payment;
use App\Models\TreatmentMethod;
use App\Services\WhatsAppService;
use App\Services\MidtransService;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function __construct(
        protected WhatsAppService $whatsapp,
        protected MidtransService $midtrans,
    ) {}

    public function index()
    {
        $branches = Branch::where('is_active', true)->get();
        $methods  = \App\Models\TreatmentMethod::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
        $allDoctors = Doctor::where('is_active', true)->get();

        return view('booking.index', compact('branches', 'methods', 'allDoctors'));
    }

    public function getDoctors(Request $request)
    {
        try {
            $branchId = $request->query('branch_id');

            if (!$branchId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Branch ID is required',
                    'data' => []
                ]);
            }

            $branchId = (int) $branchId;

            Log::info('Getting doctors for branch: ' . $branchId);

            // Coba dengan berbagai metode pencarian JSON
            $doctors = Doctor::where('is_active', true)
                ->where(function ($query) use ($branchId) {
                    // Method 1: whereJsonContains (Laravel)
                    $query->whereJsonContains('branch_ids', $branchId);

                    // Method 2: Raw JSON_CONTAINS for MySQL
                    $query->orWhereRaw('JSON_CONTAINS(branch_ids, ?)', [(string) $branchId]);

                    // Method 3: Like for string representation
                    $query->orWhere('branch_ids', 'like', '%"' . $branchId . '"%');
                })
                ->get([
                    'id',
                    'name',
                    'specialization',
                    'rating',
                    'total_patients',
                    'daily_quota',
                    'work_start',
                    'work_end',
                    'branch_ids' // Include untuk debugging
                ]);

            Log::info('Found doctors count: ' . $doctors->count());

            // Debug: log branch_ids dari setiap dokter
            foreach ($doctors as $doctor) {
                Log::info('Doctor ' . $doctor->id . ' branch_ids: ' . json_encode($doctor->branch_ids));
            }

            return response()->json([
                'success' => true,
                'data' => $doctors,
                'debug' => [
                    'branch_id' => $branchId,
                    'count' => $doctors->count(),
                    'query_used' => 'multiple_methods'
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Error in getDoctors: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
                'data' => []
            ]);
        }
    }

    public function getSlots(Request $request)
    {
        try {
            $request->validate([
                'doctor_id' => 'required|exists:doctors,id',
                'date'      => 'required|date|after_or_equal:today',
                'branch_id' => 'required|exists:branches,id',
            ]);

            $doctor = Doctor::findOrFail($request->doctor_id);
            $date   = Carbon::parse($request->date);

            // Cek hari kerja dokter
            $dayOfWeek = (int) $date->isoFormat('E'); // 1=Mon, 7=Sun
            if (!in_array($dayOfWeek, $doctor->work_days ?? [])) {
                return response()->json([
                    'success' => false,
                    'slots'   => [],
                    'message' => 'Dokter tidak praktik pada hari ini.',
                ]);
            }

            // Cek hari libur dokter
            $isOff = $doctor->offDays()->where('off_date', $date->format('Y-m-d'))->exists();
            if ($isOff) {
                return response()->json([
                    'success' => false,
                    'slots'   => [],
                    'message' => 'Dokter sedang cuti/libur pada tanggal ini.',
                ]);
            }

            // Generate slot per jam
            $start  = Carbon::parse($date->format('Y-m-d') . ' ' . $doctor->work_start);
            $end    = Carbon::parse($date->format('Y-m-d') . ' ' . $doctor->work_end);
            $slots  = [];

            while ($start < $end) {
                $timeStr = $start->format('H:i');
                $booked  = Appointment::where('doctor_id', $doctor->id)
                    ->where('appointment_date', $date->format('Y-m-d'))
                    ->where('appointment_time', $timeStr . ':00')
                    ->whereNotIn('status', ['cancelled'])
                    ->count();

                $slots[] = [
                    'time'      => $timeStr,
                    'available' => $booked === 0,
                    'status'    => $booked === 0 ? 'available' : 'full',
                ];

                $start->addHour();
            }

            return response()->json([
                'success' => true,
                'slots' => $slots
            ]);
        } catch (\Exception $e) {
            Log::error('Error in getSlots: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'slots' => [],
                'message' => 'Failed to load slots'
            ]);
        }
    }

    public function validateCoupon(Request $request)
    {
        $request->validate([
            'code'    => 'required|string',
            'price'   => 'required|numeric|min:0',
        ]);

        $coupon = Coupon::where('code', strtoupper($request->code))->first();

        if (!$coupon || !$coupon->isValid()) {
            return response()->json(['valid' => false, 'message' => 'Kode kupon tidak valid atau sudah kadaluwarsa.']);
        }

        if ($request->price < $coupon->min_purchase) {
            return response()->json([
                'valid' => false,
                'message' => 'Minimal belanja Rp ' . number_format($coupon->min_purchase, 0, ',', '.') . ' untuk menggunakan kupon ini.',
            ]);
        }

        $discount = $coupon->calculateDiscount($request->price);
        $dpAmount = round(($request->price - $discount) * 0.30);

        return response()->json([
            'valid'        => true,
            'coupon_id'    => $coupon->id,
            'discount'     => $discount,
            'discount_str' => 'Rp ' . number_format($discount, 0, ',', '.'),
            'dp_amount'    => $dpAmount,
            'dp_str'       => 'Rp ' . number_format($dpAmount, 0, ',', '.'),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'branch_id'       => 'required|exists:branches,id',
            'doctor_id'       => 'required|exists:doctors,id',
            'method'          => 'required|exists:treatment_methods,id', // ubah validasi
            'date'            => 'required|date|after_or_equal:today',
            'time'            => 'required',
            'parent_name'     => 'required|string|max:100',
            'whatsapp'        => 'required|string|max:20',
            'email'           => 'nullable|email',
            'address'         => 'nullable|string',
            'patient_name'    => 'required|string|max:100',
            'birth_date'      => 'required|date',
            'weight'          => 'nullable|numeric',
            'allergy_history' => 'nullable|string',
            'disease_history' => 'nullable|string',
            'coupon_code'     => 'nullable|string|max:50',
        ]);

        // Cek slot masih tersedia
        $alreadyBooked = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->date)
            ->where('appointment_time', $request->time . ':00')
            ->whereNotIn('status', ['cancelled'])
            ->exists();

        if ($alreadyBooked) {
            return back()->withInput()
                ->with('error', 'Maaf, slot jam ' . $request->time . ' sudah penuh.');
        }

        DB::beginTransaction();
        try {
            $patient = Patient::create([
                'user_id'         => auth()->id(),
                'parent_name'     => $request->parent_name,
                'whatsapp'        => $request->whatsapp,
                'email'           => $request->email,
                'address'         => $request->address,
                'patient_name'    => $request->patient_name,
                'birth_date'      => $request->birth_date,
                'weight'          => $request->weight,
                'allergy_history' => $request->allergy_history,
                'disease_history' => $request->disease_history,
            ]);

            // Ambil data treatment method dari DB
            $treatmentMethod = TreatmentMethod::findOrFail($request->method);
            $totalPrice  = $treatmentMethod->price;
            $discountAmount = 0;
            $couponId = null;

            // Proses kupon
            if ($request->filled('coupon_code')) {
                $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();
                if ($coupon && $coupon->isValid() && $totalPrice >= $coupon->min_purchase) {
                    $discountAmount = $coupon->calculateDiscount($totalPrice);
                    $couponId = $coupon->id;
                    $coupon->increment('used_count');
                }
            }

            $netPrice  = $totalPrice - $discountAmount;
            $dpAmount  = round($netPrice * 0.30);
            $bookingCode = Appointment::generateCode();

            $queueNumber = Appointment::where('appointment_date', $request->date)
                ->where('branch_id', $request->branch_id)
                ->whereNotIn('status', ['cancelled'])
                ->count() + 1;

            $appointment = Appointment::create([
                'user_id'             => auth()->id(),
                'booking_code'        => $bookingCode,
                'patient_id'          => $patient->id,
                'doctor_id'           => $request->doctor_id,
                'branch_id'           => $request->branch_id,
                'method'              => $treatmentMethod->code, // tetap simpan code untuk kompatibilitas
                'treatment_method_id' => $treatmentMethod->id,    // relasi baru
                'appointment_date'    => $request->date,
                'appointment_time'    => $request->time . ':00',
                'queue_number'        => $queueNumber,
                'total_price'         => $totalPrice,
                'dp_amount'           => $dpAmount,
                'discount_amount'     => $discountAmount,
                'coupon_id'           => $couponId,
                'status'              => 'pending',
            ]);

            DB::commit();

            $snapResult = $this->midtrans->createSnapToken($appointment);

            if (!$snapResult['success']) {
                Log::error('Snap token gagal: ' . ($snapResult['message'] ?? ''));
                return redirect()->route('booking.payment', $bookingCode)
                    ->with('warning', 'Booking berhasil, namun gateway pembayaran bermasalah. Silakan hubungi admin.');
            }

            try {
                $this->whatsapp->sendBookingConfirmation($appointment);
            } catch (\Exception $e) {
                Log::error('WA notification failed: ' . $e->getMessage());
            }

            return redirect()->route('booking.payment', [
                'code'       => $bookingCode,
                'snap_token' => $snapResult['snap_token'],
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Booking error: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function payment(Request $request, string $code)
    {
        try {
            $appointment = Appointment::with(['patient', 'doctor', 'branch', 'payment'])
                ->where('booking_code', $code)
                ->firstOrFail();

            // Jika sudah confirmed, redirect ke success page
            if ($appointment->status === 'confirmed') {
                return redirect()->route('booking.success', $code)
                    ->with('success', 'Pembayaran sudah dikonfirmasi.');
            }

            // Jika sudah paid tapi status masih pending, update dulu
            if ($appointment->payment && $appointment->payment->status === 'paid' && $appointment->status !== 'confirmed') {
                $appointment->update(['status' => 'confirmed']);
                return redirect()->route('booking.success', $code)
                    ->with('success', 'Pembayaran sudah dikonfirmasi.');
            }

            $snapToken = $request->query('snap_token');

            // Kalau tidak ada snap_token di URL, generate ulang
            if (!$snapToken && $appointment->status !== 'confirmed') {
                $snapResult = $this->midtrans->createSnapToken($appointment);
                $snapToken  = $snapResult['snap_token'] ?? null;

                if (!$snapToken) {
                    Log::error('Failed to regenerate snap token for ' . $code . ': ' . ($snapResult['message'] ?? 'unknown'));
                } else {
                    Log::info('Snap token regenerated for ' . $code);
                }
            }

            $clientKey  = config('services.midtrans.client_key');
            $snapUrl    = config('services.midtrans.snap_url');

            return view('booking.payment', compact(
                'appointment',
                'snapToken',
                'clientKey',
                'snapUrl'
            ));
        } catch (\Exception $e) {
            Log::error('Payment page error: ' . $e->getMessage());
            return redirect()->route('booking.index')
                ->with('error', 'Data booking tidak ditemukan.');
        }
    }

    public function confirmPayment(Request $request, string $code)
    {
        try {
            $appointment = Appointment::with('payment')
                ->where('booking_code', $code)
                ->firstOrFail();

            $payload = $request->all();
            $orderId = $payload['order_id'] ?? null;
            $transactionStatus = $payload['transaction_status'] ?? $payload['status'] ?? null;
            $transactionId = $payload['transaction_id'] ?? null;
            $paymentType = $payload['payment_type'] ?? null;

            \Log::info('Confirm payment called for booking: ' . $code, [
                'payload' => $payload,
                'transaction_status' => $transactionStatus
            ]);

            if (!$orderId) {
                return response()->json(['success' => false, 'message' => 'Order ID missing'], 400);
            }

            $status = match ($transactionStatus) {
                'capture', 'settlement' => 'paid',
                'pending' => 'pending',
                'deny', 'cancel', 'failure' => 'failed',
                'expire' => 'expired',
                default => $appointment->payment->status ?? 'pending',
            };

            // Update atau create payment record
            $payment = $appointment->payment()->updateOrCreate(
                ['appointment_id' => $appointment->id],
                [
                    'order_id' => $orderId,
                    'transaction_id' => $transactionId,
                    'payment_method' => $paymentType,
                    'status' => $status,
                    'midtrans_response' => $payload,
                    'paid_at' => $status === 'paid' ? now() : null,
                ]
            );

            // Update appointment status jika payment success
            if ($status === 'paid' && $appointment->status !== 'confirmed') {
                $appointment->update(['status' => 'confirmed']);
                \Log::info('Appointment confirmed: ' . $code);

                // Kirim notifikasi WA
                try {
                    $this->whatsapp->sendPaymentConfirmation($appointment);
                } catch (\Exception $e) {
                    \Log::error('WA notification failed: ' . $e->getMessage());
                }
            }

            return response()->json([
                'success' => true,
                'status' => $status,
                'appointment_status' => $appointment->fresh()->status
            ]);
        } catch (\Exception $e) {
            \Log::error('Confirm payment error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function success(string $code)
    {
        try {
            $appointment = Appointment::with(['patient', 'doctor', 'branch', 'payment'])
                ->where('booking_code', $code)
                ->firstOrFail();

            return view('booking.success', compact('appointment'));
        } catch (\Exception $e) {
            Log::error('Success page error: ' . $e->getMessage());
            return redirect()->route('booking.index')
                ->with('error', 'Data booking tidak ditemukan.');
        }
    }

    public function paymentNotification(Request $request)
    {
        try {
            $result = $this->midtrans->handleNotification();

            if (!$result['success']) {
                Log::error('Midtrans notification error: ' . ($result['message'] ?? 'Unknown error'));
                return response()->json(['message' => 'Error'], 500);
            }

            $orderId = $result['order_id'];
            $payment = Payment::where('order_id', $orderId)->first();

            if (!$payment) {
                Log::warning('Payment not found for order_id: ' . $orderId);
                return response()->json(['message' => 'Payment not found'], 404);
            }

            $payment->update([
                'status'             => $result['status'],
                'transaction_id'     => $result['transaction_id'],
                'payment_method'     => $result['payment_type'],
                'midtrans_response'  => $request->all(),
                'paid_at'            => $result['status'] === 'paid' ? now() : null,
            ]);

            if ($result['status'] === 'paid') {
                $payment->appointment->update(['status' => 'confirmed']);
                try {
                    $this->whatsapp->sendPaymentConfirmation($payment->appointment);
                } catch (\Exception $e) {
                    Log::error('WA notification failed: ' . $e->getMessage());
                }
            }

            return response()->json(['message' => 'OK']);
        } catch (\Exception $e) {
            Log::error('Payment notification error: ' . $e->getMessage());
            return response()->json(['message' => 'Error'], 500);
        }
    }

    public function checkStatus(string $code)
    {
        try {
            $appointment = Appointment::with('payment')
                ->where('booking_code', $code)
                ->firstOrFail();

            // Kalau sudah confirmed, langsung return
            if ($appointment->status === 'confirmed') {
                return response()->json([
                    'success' => true,
                    'status'  => 'confirmed',
                    'payment_status' => $appointment->payment->status ?? 'paid',
                    'booking_code' => $code,
                ]);
            }

            // Kalau belum ada record payment sama sekali, tidak perlu cek ke Midtrans
            if (!$appointment->payment || !$appointment->payment->order_id) {
                return response()->json([
                    'success'        => true,
                    'status'         => $appointment->status,
                    'payment_status' => $appointment->payment->status ?? 'pending',
                    'booking_code'   => $code,
                ]);
            }

            $orderId = $appointment->payment->order_id;

            // Cek langsung ke Midtrans API
            $midtransStatus = $this->midtrans->getStatus($orderId);

            if ($midtransStatus['success']) {
                $status = $midtransStatus['status'];

                $appointment->payment()->updateOrCreate(
                    ['appointment_id' => $appointment->id],
                    [
                        'order_id'          => $orderId,
                        'transaction_id'    => $midtransStatus['transaction_id'],
                        'payment_method'    => $midtransStatus['payment_type'],
                        'status'            => $status,
                        'midtrans_response' => json_decode(json_encode($midtransStatus['raw']), true),
                        'paid_at'           => $status === 'paid' ? now() : null,
                    ]
                );

                if ($status === 'paid' && $appointment->status !== 'confirmed') {
                    $appointment->update(['status' => 'confirmed']);

                    try {
                        $this->whatsapp->sendPaymentConfirmation($appointment->fresh(['patient', 'doctor', 'branch']));
                    } catch (\Exception $e) {
                        Log::error('WA notification failed: ' . $e->getMessage());
                    }
                }
            } else {
                // Midtrans gagal kasih status (misal transaksi belum pernah dibuat / 404)
                // Jangan anggap error fatal, cukup return status payment lokal
                Log::warning('Midtrans getStatus failed for ' . $orderId . ': ' . ($midtransStatus['message'] ?? ''));
            }

            $appointment->refresh();

            return response()->json([
                'success'        => true,
                'status'         => $appointment->status,
                'payment_status' => $appointment->payment->status ?? 'pending',
                'booking_code'   => $code,
            ]);
        } catch (\Exception $e) {
            Log::error('Check status error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'status'  => $appointment->status ?? 'pending',
                'payment_status' => 'pending',
                'message' => $e->getMessage(),
            ], 200); // tetap 200 supaya frontend tidak stuck
        }
    }
}
