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

class RegistrationController extends Controller
{
    public function createStep1(Request $request)
    {
        $data = Session::get('registration_data', []);
        $programs = Program::where('status', 'Buka')->get();

        // Determine the selected program ID
        $selectedProgramId = null;
        if ($request->has('program_id')) {
            $selectedProgramId = $request->query('program_id');
        } elseif (isset($data['program_id'])) {
            $selectedProgramId = $data['program_id'];
        } elseif (old('program_id')) {
            $selectedProgramId = old('program_id');
        }

        return view('registration.step1', compact('data', 'programs', 'selectedProgramId'));
    }

    public function storeStep1(Request $request)
    {
        Log::info('Incoming request data for storeStep1: ' . json_encode($request->all())); // Log all incoming data
        
        $nik = trim($request->input('nik')); // Added trim()
        Log::info('NIK from request input: ' . ($nik ?? 'null')); // Log NIK input
        
dd('NIK from request: ' . $nik, 'Prefix: ' . substr($nik, 0, 4)); // TEMPORARY DD FOR DEBUGGING

        $nikPrefix = substr($nik, 0, 4);
        Log::info('NIK Prefix for validation: ' . $nikPrefix); // Log NIK prefix

        if ($nikPrefix !== '3506' && $nikPrefix !== '3571') {
            Log::warning('NIK rejected: Prefix did not match 3506 or 3571. Actual prefix: ' . $nikPrefix); // Additional logging
            return redirect()->route('registration.nik-error');
        }

        $validated = $request->validate([
            'nik' => 'required|string|digits:16',
            'full_name' => 'required|string|min:3|max:255',
            'email' => 'required|email|max:255',
            'program_id' => 'required|exists:programs,program_id',
        ]);

        Log::info('Validated data after initial validation: ' . json_encode($validated)); // Log validated data

        // Age validation based on NIK
        $day = (int)substr($nik, 6, 2);
        $month = (int)substr($nik, 8, 2);
        $year = (int)substr($nik, 10, 2);

        // Determine gender from NIK
        $gender = ($day > 31) ? 'Perempuan' : 'Laki-laki';

        // Adjust day for female NIK
        if ($day > 31) {
            $day -= 40;
        }

        // Determine the full birth year
        $currentYearTwoDigits = (int)Carbon::now()->format('y');
        $fullYear = ($year <= $currentYearTwoDigits) ? (2000 + $year) : (1900 + $year);
        
        try {
            $birthDate = Carbon::createSafe($fullYear, $month, $day);
            $age = $birthDate->age;

            if ($age < 17 || $age > 40) {
                Log::warning('NIK rejected: Age out of range (17-40). Calculated age: ' . $age); // Additional logging
                return redirect()->route('registration.age-error');
            }
        } catch (\Exception $e) {
            Log::error('NIK date parsing error: ' . $e->getMessage() . ' for NIK: ' . $nik); // Additional logging
            throw ValidationException::withMessages(['nik' => 'NIK yang Anda masukkan memiliki format tanggal lahir yang tidak valid.']);
        }

        if (Participant::where('nik', $validated['nik'])->exists()) {
            Log::warning('NIK rejected: NIK already registered. NIK: ' . $validated['nik']); // Additional logging
            throw ValidationException::withMessages(['nik' => 'NIK yang Anda masukkan sudah terdaftar dalam sistem.']);
        }
        if (Participant::where('email', $validated['email'])->exists()) {
            Log::warning('Email rejected: Email already registered. Email: ' . $validated['email']); // Additional logging
            throw ValidationException::withMessages(['email' => 'Email yang Anda masukkan sudah terdaftar dalam sistem.']);
        }

        // Store the parsed birth date and gender in the session
        $validated['date_of_birth'] = $birthDate->format('Y-m-d');
        $validated['gender'] = $gender; // Store gender in session

        // Extract regional codes from NIK
        $kabupatenKotaCodeFromNik = substr($nik, 0, 4); 
        $kecamatanCodeFromNik = substr($nik, 0, 6); 

        $kabupatenKotaName = null;
        $kecamatanName = null;

        // Fetch Kabupaten/Kota and Kecamatan names from the database
        $kecamatanData = Kecamatan::where('kode_wilayah', $kecamatanCodeFromNik)->first();
        
        if (!$kecamatanData) {
            // Fallback: try to find any kecamatan within the regency/city. This should be a last resort.
            // It's better to ensure that the 6-digit NIK code is always valid and present.
            $kecamatanData = Kecamatan::where('kode_wilayah', 'like', $kabupatenKotaCodeFromNik . '__')->first();
            if ($kecamatanData) {
                Log::warning("Kecamatan not found by exact 6-digit code ({$kecamatanCodeFromNik}), falling back to 4-digit prefix. Found: " . $kecamatanData->nama_kecamatan); // Additional logging
            } else {
                Log::error("No Kecamatan data found for NIK prefix {$kabupatenKotaCodeFromNik}"); // Additional logging
            }
        } else {
            Log::info("Kecamatan found by exact 6-digit code: " . $kecamatanData->nama_kecamatan); // Additional logging
        }

        if ($kecamatanData) {
            $kabupatenKotaName = $kecamatanData->nama_kabupaten_kota;
            $kecamatanName = $kecamatanData->nama_kecamatan;
        } else {
            // Handle case where no kecamatan data is found at all
            // This might indicate an invalid NIK structure or missing data in the 'kecamatan' table.
            Log::error("Could not determine Kabupaten/Kota or Kecamatan name for NIK: " . $nik); // Additional logging
            throw ValidationException::withMessages(['nik' => 'NIK yang Anda masukkan tidak dapat diverifikasi untuk wilayah.']);
        }

        // Store address components in session
        $addressData = [
            'province' => 'Jawa Timur',
            'kabupaten_kota' => $kabupatenKotaName,
            'kecamatan' => $kecamatanName,
            'desa' => null, // Will be filled in step2
            'jalan' => null, // Will be filled in step2
        ];
        
        Session::put('registration_data', array_merge(Session::get('registration_data', []), $validated, $addressData));
        return redirect()->route('registration.create.step2');
    }

    public function nikError()
    {
        return view('registration.nik-error');
    }

    public function ageError()
    {
        return view('registration.age-error');
    }

    public function createStep2()
    {
        if (!Session::has('registration_data.program_id')) {
            return redirect()->route('registration.create.step1')->with('error', 'Silakan lengkapi Langkah 1 terlebih dahulu.');
        }
        $data = Session::get('registration_data', []);
        return view('registration.step2', compact('data'));
    }

    public function storeStep2(Request $request)
    {
        $validated = $request->validate([
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'desa' => 'required|string|min:3|max:255',
            'jalan' => 'required|string|min:5|max:255',
            'phone_number' => 'required|string|min:10|max:15',
            'last_education' => 'required|string',
        ]);

        $data = Session::get('registration_data');
        
        // Combine address components into a single string for the 'address' column
        // Format: Jalan, Desa, Kecamatan, Kabupaten/Kota, Provinsi
        $fullAddress = sprintf(
            "%s, Desa %s, Kecamatan %s, %s, Provinsi %s",
            $validated['jalan'],
            $validated['desa'],
            $data['kecamatan'] ?? '-',
            $data['kabupaten_kota'] ?? '-',
            $data['province'] ?? '-'
        );

        // Add the combined address to the validated data
        $validated['address'] = $fullAddress;

        Session::put('registration_data', array_merge($data, $validated));
        return redirect()->route('registration.create.step3');
    }
    
    public function createStep3()
    {
        if (!Session::has('registration_data.phone_number')) {
            return redirect()->route('registration.create.step2')->with('error', 'Silakan lengkapi Langkah 2 terlebih dahulu.');
        }
        $data = Session::get('registration_data', []);
        return view('registration.step3', compact('data'));
    }

    /**
     * Store Step 3 Data: Document Upload directly to Supabase.
     */
    public function storeStep3(Request $request)
    {
        $request->validate([
            'ktp_file' => 'required|file|image|mimes:jpg,jpeg,png|max:2048',
            'pas_foto_file' => 'required|file|image|mimes:jpg,jpeg,png|max:2048',
            'ijazah_file' => 'required|file|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = Session::get('registration_data');
        $nik = $data['nik'];
        $paths = [];

        $supabaseUrl = rtrim(env('SUPABASE_URL'), '/');
        $supabaseKey = env('SUPABASE_SERVICE_ROLE_KEY');
        $supabaseBucket = env('SUPABASE_BUCKET');

        $pathMappings = [
            'ktp_file' => '/ktp',
            'pas_foto_file' => '/pas',
            'ijazah_file' => '/ijazah',
        ];

        foreach ($pathMappings as $key => $folder) {
            if ($request->hasFile($key)) {
                $file = $request->file($key);
                $fileName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . $nik . '-' . time() . '.' . $file->getClientOriginalExtension();
                $filePath = "{$folder}/{$fileName}";

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $supabaseKey,
                    'Content-Type' => $file->getMimeType(),
                ])->withBody(
                    file_get_contents($file->getRealPath()), $file->getMimeType()
                )->post("{$supabaseUrl}/storage/v1/object/{$supabaseBucket}/{$filePath}");

                if ($response->failed()) {
                    return back()->with('error', 'Gagal mengunggah file. Silakan coba lagi.');
                }
                
                $paths[str_replace('_file', '_url', $key)] = "{$supabaseUrl}/storage/v1/object/public/{$supabaseBucket}/{$filePath}";
            }
        }

        Session::put('registration_data', array_merge($data, $paths));
        
        return redirect()->route('registration.confirmation');
    }

    public function confirmation()
    {
        if (!Session::has('registration_data.ktp_url')) {
            return redirect()->route('registration.create.step3')->with('error', 'Silakan lengkapi Langkah 3 terlebih dahulu.');
        }
        $data = Session::get('registration_data');
        $program = Program::with(['organizer', 'instructors'])->find($data['program_id']);
        return view('registration.confirmation', compact('data', 'program'));
    }

    public function success()
    {
        $successData = Session::get('success_registration');
        if (empty($successData) || !isset($successData['nik'])) {
            return redirect()->route('registration.create.step1')->with('error', 'Data pendaftaran tidak ditemukan atau sesi telah berakhir.');
        }

        $participant = Participant::where('nik', $successData['nik'])->first();
        $registration = null;
        $progress = null;

        if ($participant) {
            $registration = Registration::where('participant_id', $participant->participant_id)
                                ->latest('registration_date')
                                ->first();
            if ($registration) {
                $progress = $registration->getCurrentProgressStep();
            }
        }
        
        Session::forget('success_registration'); // Clear it after retrieving
        return view('registration.success', compact('successData', 'registration', 'progress'));
    }

    public function store(Request $request)
    {
        $data = Session::get('registration_data');
        if (empty($data['nik']) || empty($data['program_id']) || empty($data['ktp_url'])) {
             return redirect()->route('registration.create.step1')->with('error', 'Sesi Anda telah berakhir. Silakan mulai lagi.');
        }

        try {
            // Prepare participant data, now correctly mapping 'gender' from session to 'jenis_kelamin', etc.
            $participantData = Arr::only($data, (new Participant)->getFillable());
            $participantData['jenis_kelamin'] = $data['gender'];

            $participant = Participant::create($participantData);
            
            // Ensure participant_id is available before creating registration
            if (!$participant->participant_id) {
                throw new \Exception("Failed to retrieve participant_id after creation.");
            }

            // Generate a unique registration number
            $regNumber = '';
            do {
                $date = Carbon::now(); // Use Carbon for consistent date handling
                $regNumber = 'REG-' . $date->format('Ym') . '-' . strtoupper(Str::random(6));
            } while (Registration::where('registration_number', $regNumber)->exists());
            
            $registration = Registration::create([
                'participant_id' => $participant->participant_id,
                'program_id' => $data['program_id'],
                'registration_number' => $regNumber,
                'status' => 'menunggu',
                'registration_date' => $date, // Use Carbon instance
            ]);

            Session::forget('registration_data');
            Session::put('success_registration', [
                'nik' => $participant->nik,
                'full_name' => $participant->full_name
            ]);

            return redirect()->route('registration.success');
        } catch (\Exception $e) {
            $errorId = Str::uuid();
            Log::error("Registration Fatal Error [{$errorId}]: " . $e->getMessage() . "\n" . $e->getTraceAsString());
            return redirect()->route('registration.create.step1')->with('error', "Terjadi kesalahan fatal saat menyimpan data. Silakan coba lagi. Error ID: {$errorId}");
        }
    }
}