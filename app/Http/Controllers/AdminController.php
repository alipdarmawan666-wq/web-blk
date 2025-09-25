<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function programs()
    {
        $programs = Program::orderBy('created_at', 'desc')->get();
        return view('admin.pelatihan.index', compact('programs'));
    }

    public function verifiedRegistrations()
    {
        $registrations = Registration::where('status', 'disetujui')->with('program')->get();
        return view('admin.peserta.verified', compact('registrations'));
    }

    public function verifyRegistrations()
    {
        $registrations = Registration::where('status', 'menunggu')->with('participant')->get(); // Load participant data
        return view('admin.peserta.verify', compact('registrations'));
    }

    public function updateRegistrationStatus(Request $request, Registration $registration)
    {
        try {
            $request->validate([
                'status' => 'required|in:disetujui,ditolak',
            ]);

            $registration->status = $request->status;
            $registration->save();

            if ($request->status === 'disetujui') {
                // Pastikan participant dimuat
                $registration->load('participant');
                if ($registration->participant) {
                    User::updateOrCreate(
                        ['email' => $registration->participant->email],
                        [
                            'name' => $registration->participant->full_name,
                            'password' => Hash::make($registration->participant->nik),
                            'role' => 'peserta',
                            'is_admin' => false,
                        ]
                    );
                }
            }

            $message = ($request->status === 'disetujui') ? 'Registrasi berhasil diverifikasi dan akun peserta telah dibuat/diperbarui.' : 'Registrasi berhasil ditolak.';

            return redirect()->route('admin.registrations.verify')->with('success', $message);
        } catch (ValidationException $e) {
            return redirect()->back()->with('error', 'Validasi gagal. Mohon periksa kembali masukan Anda.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
