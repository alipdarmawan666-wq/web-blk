<?php

namespace App\Http\Controllers;

use App\Models\Participant;
use App\Models\Program;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon; // Import Carbon
use App\Models\Kecamatan; // Import Kecamatan Model

class StatusController extends Controller
{
    /**
     * Display the status check form.
     */
    public function index()
    {
        return view('status.index');
    }

    /**
     * Check the registration status using NIK.
     */
    public function check(Request $request)
    {
        $request->validate([
            'nik' => 'required|string|digits:16',
        ]);

        $participant = Participant::where('nik', $request->input('nik'))
            ->with(['registrations' => function($query) {
                $query->latest('registration_date'); // Eager load the latest registration
            }, 'registrations.program'])
            ->first();

        if (!$participant) {
            return redirect()->route('status.index')->with('not_found', true)->withInput();
        }

        $registration = $participant->registrations->first(); // Get the latest registration
        $progress = null;

        if ($registration) {
            $progress = $registration->getCurrentProgressStep();
        }

        return view('status.index', ['result' => $participant, 'registration' => $registration, 'progress' => $progress]);
    }
}