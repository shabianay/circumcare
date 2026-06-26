<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PasswordResetController extends Controller
{
    // ── Halaman form request reset ──
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // ── Proses kirim email reset ──
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.exists'   => 'Email tidak terdaftar di sistem kami.',
        ]);

        $user = User::where('email', $request->email)->first();

        // Generate token unik
        $token = Str::random(64);

        // Hapus token lama kalau ada
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        // Simpan token baru
        DB::table('password_reset_tokens')->insert([
            'email'      => $request->email,
            'token'      => Hash::make($token),
            'created_at' => Carbon::now(),
        ]);

        // Kirim email
        $resetUrl = route('user.password.reset.form', [
            'token' => $token,
            'email' => $request->email,
        ]);

        try {
            Mail::send('emails.password-reset', [
                'user'     => $user,
                'resetUrl' => $resetUrl,
            ], function ($message) use ($user) {
                $message->to($user->email, $user->name)
                    ->subject('Reset Password – CircumCare');
            });

            return back()->with(
                'success',
                'Link reset password telah dikirim ke ' . $request->email .
                    '. Silakan cek inbox (dan folder spam) Anda.'
            );
        } catch (\Exception $e) {
            \Log::error('Password reset mail failed: ' . $e->getMessage());
            return back()->with('error', 'Gagal mengirim email. Silakan coba lagi.');
        }
    }

    // ── Halaman form reset password baru ──
    public function showResetForm(Request $request, string $token)
    {
        $email = $request->query('email');

        // Cek token valid
        $record = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->first();

        if (!$record || !Hash::check($token, $record->token)) {
            return redirect()->route('user.password.forgot')
                ->with('error', 'Link reset password tidak valid atau sudah kedaluwarsa.');
        }

        // Cek expired (60 menit)
        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();
            return redirect()->route('user.password.forgot')
                ->with('error', 'Link reset password sudah kedaluwarsa. Silakan minta ulang.');
        }

        return view('auth.reset-password', compact('token', 'email'));
    }

    // ── Proses simpan password baru ──
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|confirmed|min:8',
        ], [
            'email.exists'       => 'Email tidak ditemukan.',
            'password.required'  => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        // Verifikasi token
        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->with('error', 'Token tidak valid atau sudah kedaluwarsa.');
        }

        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return redirect()->route('user.password.forgot')
                ->with('error', 'Link reset password sudah kedaluwarsa. Silakan minta ulang.');
        }

        // Update password
        User::where('email', $request->email)->update([
            'password' => Hash::make($request->password),
        ]);

        // Hapus token setelah dipakai
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('user.login')
            ->with('success', 'Password berhasil direset! Silakan login dengan password baru Anda.');
    }
}
