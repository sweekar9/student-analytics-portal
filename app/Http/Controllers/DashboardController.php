<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * A single entry point that renders the correct dashboard for the
     * signed-in user's role. Each view is fed role-appropriate data.
     */
    public function index(): View
    {
        $user = auth()->user();

        return match (true) {
            $user->isAdmin()   => $this->admin(),
            $user->isTeacher() => $this->teacher(),
            $user->isStudent() => $this->student(),
            $user->isParent()  => $this->parent(),
            default            => view('dashboard.blank'),
        };
    }

    private function admin(): View
    {
        return view('dashboard.admin');
    }

    private function teacher(): View
    {
        return view('dashboard.teacher');
    }

    private function student(): View
    {
        return view('dashboard.student');
    }

    private function parent(): View
    {
        return view('dashboard.parent');
    }
}
