<?php

namespace App\Jobs;

use App\Models\Email;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

/**
 * Job para enviar un email y actualizar su estado a 'sent'.
 * Se ejecuta cuando el worker de colas lo procesa.
 */
class SendEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $email;

    public function __construct(Email $email)
    {
        $this->email = $email;
    }

    public function handle()
    {
        // Lógica de envío (ejemplo con Mail::send)
        Mail::send([], [], function ($message) {
            $message->to($this->email->recipient)
                    ->subject($this->email->subject)
                    ->setBody($this->email->body, 'text/html');
        });

        // Actualizar estado
        $this->email->update(['status' => 'sent']);
    }
}