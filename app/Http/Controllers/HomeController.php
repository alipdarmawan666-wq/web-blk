<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\Program;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page with FAQs and featured programs.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $faqs = Faq::all();
        
        // Ambil 3 program terbaru yang statusnya 'Buka' sebagai program unggulan
        $featuredPrograms = Program::with(['organizer', 'instructors'])
                              ->where('status', 'Buka')
                              ->orderBy('start_date', 'desc')
                              ->limit(3)
                              ->get();
                              
        return view('home', compact('faqs', 'featuredPrograms'));
    }
}
