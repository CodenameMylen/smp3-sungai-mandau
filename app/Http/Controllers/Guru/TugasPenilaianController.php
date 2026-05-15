<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\TaskSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TugasPenilaianController extends Controller
{
    public function index(): View
    {
        $teacher = auth()->user()->teacher;

        return view('guru.tugas-penilaian.index', [
            'items' => TaskSubmission::query()
                ->select('task_submissions.*')
                ->join('tasks', 'tasks.id', '=', 'task_submissions.task_id')
                ->join('teacher_subject_classes', 'teacher_subject_classes.id', '=', 'tasks.teacher_subject_class_id')
                ->where('teacher_subject_classes.teacher_id', $teacher?->id)
                ->latest('task_submissions.id')
                ->paginate(15),
        ]);
    }

    public function grade(Request $request, TaskSubmission $taskSubmission): RedirectResponse
    {
        $teacher = auth()->user()->teacher;
        $isOwnedSubmission = TaskSubmission::query()
            ->join('tasks', 'tasks.id', '=', 'task_submissions.task_id')
            ->join('teacher_subject_classes', 'teacher_subject_classes.id', '=', 'tasks.teacher_subject_class_id')
            ->where('task_submissions.id', $taskSubmission->id)
            ->where('teacher_subject_classes.teacher_id', $teacher?->id)
            ->exists();

        abort_unless($isOwnedSubmission, 403);

        $request->validate([
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
            'catatan_guru' => ['nullable', 'string'],
        ]);

        $taskSubmission->update([
            'nilai' => $request->nilai,
            'catatan_guru' => $request->catatan_guru,
            'graded_at' => now(),
        ]);

        return back()->with('success', 'Nilai tugas berhasil disimpan.');
    }
}
