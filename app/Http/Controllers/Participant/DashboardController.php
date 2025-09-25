<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Registration;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $participant = $user->participant; 

        $registration = null;
        $progress = null;

        if ($participant) {
            $registration = Registration::where('participant_id', $participant->participant_id)
                                ->with('program.organizer') 
                                ->latest('registration_date') 
                                ->first();
            if ($registration) {
                $progress = $registration->getCurrentProgressStep();
            }
        }

        return view('participant.dashboard', compact('user', 'registration', 'progress'));
    }
}
