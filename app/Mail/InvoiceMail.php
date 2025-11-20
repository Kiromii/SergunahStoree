<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $meta;

    public function __construct(Order $order, array $meta = [])
    {
        $this->order = $order;
        $this->meta = $meta ?? [];
    }

    public function build()
    {
        // Use a full HTML view for the invoice so we can control layout and styles
        $mail = $this->subject('Invoice Pesanan #' . $this->order->id)
            ->view('emails.invoice', ['order' => $this->order, 'meta' => $this->meta]);

        // Attach the same rendered HTML as a file for recipients who want to download
        try {
            $html = view('emails.invoice', ['order' => $this->order, 'meta' => $this->meta])->render();
            $mail->attachData($html, 'invoice-' . $this->order->id . '.html', [
                'mime' => 'text/html',
            ]);

            // If dompdf is installed (barryvdh/laravel-dompdf), render and attach PDF
            if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
                try {
                    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('emails.invoice', ['order' => $this->order, 'meta' => $this->meta]);
                    $mail->attachData($pdf->output(), 'invoice-' . $this->order->id . '.pdf', ['mime' => 'application/pdf']);
                } catch (\Exception $e) {
                    logger()->warning('Failed to generate PDF via barryvdh/dompdf: ' . $e->getMessage());
                }
            } elseif (class_exists(\Dompdf\Dompdf::class)) {
                try {
                    $dompdf = new \Dompdf\Dompdf();
                    $dompdf->loadHtml($html);
                    $dompdf->render();
                    $mail->attachData($dompdf->output(), 'invoice-' . $this->order->id . '.pdf', ['mime' => 'application/pdf']);
                } catch (\Exception $e) {
                    logger()->warning('Failed to generate PDF via Dompdf: ' . $e->getMessage());
                }
            }
        } catch (\Exception $e) {
            logger()->warning('Failed to attach invoice HTML: ' . $e->getMessage());
        }

        return $mail;
    }
}
