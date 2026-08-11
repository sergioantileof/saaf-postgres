<?php

namespace App\Jobs;

use App\Class\CodigoOtpClass;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class EnvioEmailOTPContratarReenvio implements ShouldQueue
{
    use Queueable;

    public string $email;
    public int $empresaId;

    /**
     * Create a new job instance.
     */
    public function __construct(string $email, int $empresaId)
    {
        $this->email = $email;
        $this->empresaId = $empresaId;    
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        CodigoOtpClass::reenviaCodigo($this->email, 'email', $this->empresaId);
    }
}
