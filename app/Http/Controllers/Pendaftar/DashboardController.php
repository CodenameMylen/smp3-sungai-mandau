<?php

namespace App\Http\Controllers\Pendaftar;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\StudentRegistration;
use App\Models\TeacherRegistration;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Cari berdasarkan user_id, fallback ke email jika user_id null (data lama sebelum migrasi)
        $studentRegistration = StudentRegistration::where('user_id', $user->id)
            ->orWhere(function ($q) use ($user) {
                $q->whereNull('user_id')->where('email', $user->email);
            })
            ->latest()
            ->first();

        $teacherRegistration = TeacherRegistration::where('user_id', $user->id)
            ->orWhere(function ($q) use ($user) {
                $q->whereNull('user_id')->where('email', $user->email);
            })
            ->latest()
            ->first();

        // Jika ketemu lewat email fallback, otomatis link user_id-nya
        if ($studentRegistration && is_null($studentRegistration->user_id)) {
            $studentRegistration->update(['user_id' => $user->id]);
        }
        if ($teacherRegistration && is_null($teacherRegistration->user_id)) {
            $teacherRegistration->update(['user_id' => $user->id]);
        }

        $hasRegistered = $studentRegistration || $teacherRegistration;

        $registrationType = null;
        $registrationData = null;

        if ($studentRegistration) {
            $registrationType = 'Siswa';
            $registrationData = $studentRegistration;
        } elseif ($teacherRegistration) {
            $registrationType = 'Guru';
            $registrationData = $teacherRegistration;
        }

        return view('pendaftar.dashboard', compact(
            'hasRegistered',
            'registrationType',
            'registrationData'
        ));
    }
}
