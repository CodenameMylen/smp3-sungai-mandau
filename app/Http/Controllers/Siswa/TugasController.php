<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\TaskSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TugasController extends Controller
{
    public function index(Request $request): View
    {
        $student = auth()->user()->student;

        $query = TaskSubmission::query()->where('student_id', $student?->id);

        if ($request->filled('status')) {
            $query->where('status_pengumpulan', $request->string('status')->toString());
        }

        return view('siswa.tugas.index', [
            'submissions' => $query->latest()->paginate(10),
            'tasks' => Task::query()->latest()->paginate(10),
        ]);
    }

    public function submit(Request $request, Task $task): RedirectResponse
    {
        $request->validate([
            'file_tugas' => ['required', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,zip,rar', 'max:10240'],
        ]);

        $student = auth()->user()->student;
        $submittedAt = now();

        TaskSubmission::query()->updateOrCreate(
            [
                'task_id' => $task->id,
                'student_id' => $student?->id,
            ],
            [
                'file_tugas' => $request->file('file_tugas')->store('tugas/submission', 'public'),
                'submitted_at' => $submittedAt,
                'status_pengumpulan' => $submittedAt->lte($task->deadline) ? 'tepat_waktu' : 'terlambat',
            ]
        );

        return back()->with('success', 'Tugas berhasil dikumpulkan.');
    }
}
