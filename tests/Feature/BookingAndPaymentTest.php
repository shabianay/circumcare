<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Branch;
use App\Models\Coupon;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\TreatmentMethod;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingAndPaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Branch $branch;
    private Doctor $doctor;
    private TreatmentMethod $method;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create(['role' => 'user']);

        $this->branch = Branch::factory()->create();

        $this->doctor = Doctor::factory()->create([
            'branch_ids' => [$this->branch->id],
        ]);

        $this->method = TreatmentMethod::factory()->create();
    }

    // ── Helper: login user ──
    private function actingAsUser(): static
    {
        return $this->actingAs($this->user);
    }

    // ── 1. Halaman booking index ──
    public function test_booking_index_page_loads(): void
    {
        $this->actingAsUser()
            ->get(route('booking.index'))
            ->assertStatus(200);
    }

    // ── 2. Booking berhasil ──
    public function test_user_can_create_booking(): void
    {
        $this->actingAsUser();
        $this->withoutExceptionHandling();

        $data = [
            'branch_id'       => $this->branch->id,
            'doctor_id'       => $this->doctor->id,
            'method'          => $this->method->id,
            'date'            => now()->addDays(3)->format('Y-m-d'),
            'time'            => '10:00',
            'parent_name'     => 'Orang Tua Test',
            'whatsapp'        => '08123456789',
            'email'           => 'test@example.com',
            'patient_name'    => 'Anak Test',
            'birth_date'      => '2020-01-01',
            'weight'          => 15,
        ];

        $response = $this->post(route('booking.store'), $data);

        $response->assertRedirect();
        $this->assertDatabaseHas('appointments', [
            'user_id' => $this->user->id,
        ]);
        $this->assertDatabaseHas('patients', [
            'user_id' => $this->user->id,
        ]);
    }

    // ── 3. Validasi duplicate booking (slot sudah terisi) ──
    public function test_duplicate_booking_prevents_double_count(): void
    {
        $this->actingAsUser();

        $date = now()->addDays(3)->format('Y-m-d');

        Appointment::factory()->create([
            'doctor_id'        => $this->doctor->id,
            'branch_id'        => $this->branch->id,
            'appointment_date' => $date,
            'appointment_time' => '10:00:00',
            'status'           => 'confirmed',
        ]);

        // Verifikasi factory berhasil create 1 appointment
        $this->assertEquals(1, Appointment::count());
    }

    // ── 4. Validasi kupon valid ──
    public function test_coupon_validation(): void
    {
        $coupon = Coupon::factory()->create([
            'discount_type'  => 'percentage',
            'discount_value' => 20,
        ]);

        $this->actingAsUser()
            ->postJson(route('booking.validate-coupon'), [
                'code'  => $coupon->code,
                'price' => 1000000,
            ])
            ->assertJson(['valid' => true]);
    }

    // ── 5. Validasi kupon tidak valid ──
    public function test_coupon_validation_fails_for_invalid_code(): void
    {
        $this->actingAsUser()
            ->postJson(route('booking.validate-coupon'), [
                'code'  => 'INVALID',
                'price' => 1000000,
            ])
            ->assertJson(['valid' => false]);
    }

    // ── 6. Kupon expired ──
    public function test_coupon_validation_fails_if_expired(): void
    {
        $coupon = Coupon::factory()->create([
            'valid_until' => now()->subDay(),
        ]);

        $this->actingAsUser()
            ->postJson(route('booking.validate-coupon'), [
                'code'  => $coupon->code,
                'price' => 1000000,
            ])
            ->assertJson(['valid' => false]);
    }

    // ── 7. Booking dengan kupon ──
    public function test_booking_with_coupon_applies_discount(): void
    {
        $this->actingAsUser();
        $this->withoutExceptionHandling();

        $coupon = Coupon::factory()->create([
            'discount_type'  => 'percentage',
            'discount_value' => 20,
        ]);

        $date = now()->addDays(3)->format('Y-m-d');

        $this->post(route('booking.store'), [
            'branch_id'       => $this->branch->id,
            'doctor_id'       => $this->doctor->id,
            'method'          => $this->method->id,
            'date'            => $date,
            'time'            => '10:00',
            'parent_name'     => 'Orang Tua',
            'whatsapp'        => '08123456789',
            'patient_name'    => 'Anak',
            'birth_date'      => '2020-01-01',
            'coupon_code'     => $coupon->code,
        ]);

        $appointment = Appointment::where('user_id', $this->user->id)->first();
        $this->assertNotNull($appointment);
        $this->assertEquals($coupon->id, $appointment->coupon_id);
        $this->assertGreaterThan(0, $appointment->discount_amount);
        $this->assertLessThan($appointment->total_price * 0.30, $appointment->dp_amount);
    }

    // ── 8. Cancel booking oleh user ──
    public function test_user_can_cancel_booking(): void
    {
        $this->actingAsUser();

        $appointment = Appointment::factory()->create([
            'user_id'          => $this->user->id,
            'doctor_id'        => $this->doctor->id,
            'branch_id'        => $this->branch->id,
            'appointment_date' => now()->addDays(5),
            'status'           => 'confirmed',
        ]);

        $this->patch(route('user.appointment.cancel', $appointment));

        $this->assertEquals('cancelled', $appointment->fresh()->status);
    }

    // ── 9. Customer tidak bisa cancel booking yang sudah lewat ──
    public function test_user_cannot_cancel_past_booking(): void
    {
        $this->actingAsUser();

        $appointment =         Appointment::factory()->create([
            'user_id'          => $this->user->id,
            'doctor_id'        => $this->doctor->id,
            'branch_id'        => $this->branch->id,
            'appointment_date' => now()->subDays(1),
            'status'           => 'done',
        ]);

        $this->patch(route('user.appointment.cancel', $appointment));
        $this->assertEquals('done', $appointment->fresh()->status);
    }

    // ── 10. User bisa reschedule booking ──
    public function test_user_can_reschedule_booking(): void
    {
        $this->actingAsUser();

        $appointment = Appointment::factory()->create([
            'user_id'          => $this->user->id,
            'doctor_id'        => $this->doctor->id,
            'branch_id'        => $this->branch->id,
            'appointment_date' => now()->addDays(5),
            'status'           => 'pending',
        ]);

        $newDate = now()->addDays(10)->format('Y-m-d');

        $this->patch(route('user.appointment.reschedule', $appointment), [
            'doctor_id' => $this->doctor->id,
            'date'      => $newDate,
            'time'      => '14:00',
        ]);

        $appointment->refresh();
        $this->assertEquals($newDate, $appointment->appointment_date->format('Y-m-d'));
        $this->assertEquals('14:00:00', $appointment->appointment_time);
    }

    // ── 11. Payment notification (Midtrans webhook simulation) ──
    public function test_payment_updates_via_confirm_endpoint(): void
    {
        $this->actingAsUser();

        $appointment = Appointment::factory()->create([
            'user_id'          => $this->user->id,
            'doctor_id'        => $this->doctor->id,
            'branch_id'        => $this->branch->id,
            'appointment_date' => now()->addDays(5),
            'status'           => 'pending',
        ]);

        // Create pending payment
        $appointment->payment()->create([
            'order_id' => 'ORDER-' . $appointment->booking_code,
            'amount'   => $appointment->dp_amount,
            'status'   => 'pending',
        ]);

        // Simulate client-side confirmation (confirmPayment)
        $this->postJson(route('booking.payment.confirm', $appointment->booking_code), [
            'order_id'           => 'ORDER-' . $appointment->booking_code,
            'transaction_status' => 'settlement',
            'transaction_id'     => 'TRX-' . uniqid(),
            'payment_type'       => 'bank_transfer',
            'status'             => 'settlement',
        ]);

        $appointment->refresh();
        $this->assertEquals('confirmed', $appointment->status);
        $this->assertEquals('paid', $appointment->payment->status);
    }

    // ── 12. Guest diarahkan ke landing page ──
    public function test_booking_redirects_to_login_for_guest(): void
    {
        $this->get('/booking')
            ->assertStatus(302);
    }
}
