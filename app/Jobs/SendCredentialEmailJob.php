<?php

namespace App\Jobs;

use App\Mail\StudentApprovalMail;
use App\Mail\TeacherApprovalMail;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendCredentialEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly string $type,
        public readonly string $email,
        public readonly string $nama,
        public readonly string $nomorInduk,
        public readonly string $password,
        public readonly string $loginUrl,
    ) {
    }

    public function handle(): void
    {
        if ($this->type === 'siswa') {
            Mail::to($this->email)->send(new StudentApprovalMail(
                $this->nama,
                $this->nomorInduk,
                $this->password,
                $this->loginUrl
            ));

            return;
        }

        Mail::to($this->email)->send(new TeacherApprovalMail(
            $this->nama,
            $this->nomorInduk,
            $this->password,
            $this->loginUrl
        ));
    }
}
