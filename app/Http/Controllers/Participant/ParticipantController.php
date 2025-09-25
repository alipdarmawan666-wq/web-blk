<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use App\Models\Announcement;

class ParticipantController extends Controller
{
    public function announcements(Request $request)
    {
        $search = $request->input('search');
        $query = Announcement::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'ILIKE', '%' . $search . '%')
                  ->orWhere('isi', 'ILIKE', '%' . $search . '%');
            });
        }

        $categoryOrder = [
            'Pelatihan Baru',
            'Pengumuman Uji Kompetensi',
            'Hasil Uji Kompetensi',
            'Open Recruitment',
        ];

        $announcements = $query->orderBy('created_at', 'desc')
                               ->get()
                               ->groupBy('kategori');

        $orderedAnnouncements = collect($categoryOrder)->mapWithKeys(function ($kategori) use ($announcements) {
            return [$kategori => $announcements->get($kategori, collect())];
        });

        return view('participant.announcements', compact('orderedAnnouncements', 'search'));
    }

    public function showAnnouncement(Announcement $announcement)
    {
        return view('participant.announcement.show', compact('announcement'));
    }

    public function profile()
    {
        $user = Auth::user();
        $participant = $user->participant;
        
        return view('participant.profile', compact('user', 'participant'));
    }

    public function editAccount()
    {
        $user = Auth::user();
        return view('participant.profile.edit-account', compact('user'));
    }

    public function editPassword()
    {
        return view('participant.profile.edit-password');
    }

    public function editPersonalData()
    {
        $user = Auth::user();
        $participant = $user->participant;
        return view('participant.profile.edit-personal-data', compact('user', 'participant'));
    }

    public function updatePersonalData(Request $request)
    {
        $user = Auth::user();
        $participant = $user->participant;

        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date'],
            'address' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:20'],
            'last_education' => ['required', 'string', 'max:255'],
        ]);

        $participant->fill($request->only([
            'full_name',
            'date_of_birth',
            'address',
            'phone_number',
            'last_education',
        ]));

        if ($participant->isDirty()) {
            $participant->save();
            return redirect()->route('participant.profile.index')->with('status', 'profile-updated');
        }

        return back();
    }

    public function program()
    {
        $user = Auth::user();
        $participant = $user->participant;
        $registrations = [];

        if ($participant) {
            $registrations = $participant->registrations()->with('program.organizer', 'program.instructors')->get();
        }

        return view('participant.program', compact('registrations'));
    }

    public function certificate()
    {
        return view('participant.certificate');
    }
}
