<?php

namespace App\Mail;

use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SaleInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Sale $sale,
        public string $paymentLabel,
        public string $paymentMethodLabel
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invoice ' . $this->sale->invoice_no . ' - i-TechSol',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.sale-invoice',
            with: [
                'sale' => $this->sale,
                'paymentLabel' => $this->paymentLabel,
                'paymentMethodLabel' => $this->paymentMethodLabel,
            ],
        );
    }

    public function attachments(): array
    {
        $preferredLogoPath = public_path('images/logo-itechsol.png');
        $logoPath = file_exists($preferredLogoPath) ? $preferredLogoPath : null;
        if (!$logoPath) {
            $logoCandidates = glob(public_path('images/*.{png,jpg,jpeg,webp,svg}'), GLOB_BRACE) ?: [];
            if (!empty($logoCandidates)) {
                usort($logoCandidates, static fn ($a, $b) => filemtime($b) <=> filemtime($a));
                $logoPath = $logoCandidates[0];
            }
        }

        $pdf = Pdf::loadView('sales.invoice', [
            'sale' => $this->sale,
            'paymentLabel' => $this->paymentLabel,
            'paymentMethodLabel' => $this->paymentMethodLabel,
            'logoPath' => $logoPath,
        ])->setPaper('a4', 'portrait');

        return [
            \Illuminate\Mail\Mailables\Attachment::fromData(
                fn () => $pdf->output(),
                $this->sale->invoice_no . '.pdf'
            )->withMime('application/pdf'),
        ];
    }
}
