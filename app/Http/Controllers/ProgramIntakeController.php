<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\View\View;

class ProgramIntakeController extends Controller
{
    public function contact(Program $program): View
    {
        abort_unless($program->permitsIntake('contact'), 404);

        return view('pages.contact', compact('program'));
    }

    public function internship(Program $program): View
    {
        abort_unless($program->permitsIntake('internship'), 404);

        return view('pages.internship', compact('program'));
    }
}
