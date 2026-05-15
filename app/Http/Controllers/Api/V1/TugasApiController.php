<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\TaskSubmissionRequest;
use App\Models\Task;
use App\Models\TaskSubmission;
use Illuminate\Http\JsonResponse;

class TugasApiController extends Controller
{
    public function submit(TaskSubmissionRequest $request, Task $task): JsonResponse
    {
        $student = $request->user()->student;

        if (! $student) {
            return response()->json(['message' => 'Akun bukan siswa.'], 403);
        }

        $submittedAt = now();

        $submission = TaskSubmission::query()->updateOrCreate(
            [
                'task_id' => $task->id,
                'student_id' => $student->id,
            ],
            [
                'file_tugas' => $request->file('file_tugas')->store('tugas/submission', 'public'),
                'submitted_at' => $submittedAt,
                'status_pengumpulan' => $submittedAt->lte($task->deadline) ? 'tepat_waktu' : 'terlambat',
            ]
        );

        return response()->json([
            'message' => 'Tugas berhasil dikumpulkan',
            'data' => $submission,
        ]);
    }
}
