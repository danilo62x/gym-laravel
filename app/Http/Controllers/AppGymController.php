<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AppGymController extends Controller
{
    public function dashboard(): View
    {
        return view('pages.app.dashboard', ['pageTitle' => 'Painel']);
    }

    public function students(): View
    {
        return view('pages.app.students', ['pageTitle' => 'Alunos']);
    }

    public function plans(): View
    {
        return view('pages.app.plans', ['pageTitle' => 'Planos & Matrículas']);
    }

    public function classes(): View
    {
        return view('pages.app.classes', ['pageTitle' => 'Agenda de Aulas']);
    }

    public function workouts(): View
    {
        return view('pages.app.workouts', ['pageTitle' => 'Treinos']);
    }

    public function checkin(): View
    {
        return view('pages.app.checkin', ['pageTitle' => 'Check-in']);
    }

    public function finance(): View
    {
        return view('pages.app.finance', ['pageTitle' => 'Financeiro']);
    }

    public function settings(): View
    {
        return view('pages.app.settings', ['pageTitle' => 'Configurações']);
    }
}
