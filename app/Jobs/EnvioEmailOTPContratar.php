<?php

namespace App\Jobs;

use App\Class\CodigoOtpClass;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class EnvioEmailOTPContratar implements ShouldQueue
{
    use Queueable;

    public string $email;
    public int $userId;
    public ?int $userRut;
    public int $empresaId;

    /**
     * Create a new job instance.
     */
    public function __construct(string $email, int $userId, ?int $userRut, int $empresaId)
    {
        $this->email = $email;
        $this->userId = $userId;
        $this->userRut = $userRut;
        $this->empresaId = $empresaId;    
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
                        
        $enviarOtp = new CodigoOtpClass($this->email, $this->userId, $this->userRut, $this->empresaId);
        $enviarOtp->enviarOtpEmail();

    }
}
