<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Mail\SaleInvoiceMail;
use App\Models\Sale;
use App\Models\ServiceItem;
use App\Services\WhatsAppCloudApiService;
use App\Support\AuditLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Sale::class);
        $allowedPerPage = [10, 25, 50, 100];
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $sales = Sale::with(['customer', 'cashier'])->latest()->paginate($perPage)->withQueryString();

        return view('sales.index', compact('sales', 'perPage'));
    }

    public function create(): View
    {
        $this->authorize('create', Sale::class);
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        $serviceItems = ServiceItem::where('is_active', true)->orderBy('name')->get();

        return view('sales.create', compact('customers', 'serviceItems'));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Sale::class);
        $validated = $request->validate([
            'sale_date' => ['required', 'date'],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'payment_method' => ['required', 'in:cash,transfer,qris,other'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', 'in:draft,paid,cancelled'],
            'notes' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.service_item_id' => ['required', 'exists:service_items,id'],
            'items.*.qty' => ['required', 'integer', 'min:1'],
        ]);

        $discount = (float) ($validated['discount'] ?? 0);
        $paidAmount = (float) ($validated['paid_amount'] ?? 0);
        $sale = null;

        DB::transaction(function () use ($validated, $discount, $paidAmount, &$sale) {
            $subtotal = 0;
            $resolvedItems = [];

            foreach ($validated['items'] as $item) {
                $service = ServiceItem::findOrFail($item['service_item_id']);
                $qty = (int) $item['qty'];
                $lineTotal = $qty * (float) $service->price;
                $subtotal += $lineTotal;

                $resolvedItems[] = [
                    'service_item_id' => $service->id,
                    'item_name' => $service->name,
                    'qty' => $qty,
                    'unit_price' => $service->price,
                    'line_total' => $lineTotal,
                ];
            }

            $total = max(0, $subtotal - $discount);
            $changeAmount = max(0, $paidAmount - $total);

            $sale = Sale::create([
                'invoice_no' => $this->generateInvoiceNo(),
                'sale_date' => $validated['sale_date'],
                'customer_id' => $validated['customer_id'] ?? null,
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total' => $total,
                'payment_method' => $validated['payment_method'],
                'paid_amount' => $paidAmount,
                'change_amount' => $changeAmount,
                'notes' => $validated['notes'] ?? null,
                'status' => $validated['status'],
            ]);

            $sale->items()->createMany($resolvedItems);
            AuditLogger::log('sale.created', Sale::class, $sale->id, [
                'invoice_no' => $sale->invoice_no,
                'total' => $sale->total,
                'status' => $sale->status,
                'items_count' => count($resolvedItems),
            ]);
        });

        return redirect()->route('sales.show', $sale)->with('success', 'Transaksi berhasil disimpan.');
    }

    public function show(Sale $sale): View
    {
        $this->authorize('view', $sale);
        $sale->load(['customer', 'cashier', 'items.serviceItem']);

        return view('sales.show', compact('sale'));
    }

    public function destroy(Sale $sale): RedirectResponse
    {
        $this->authorize('delete', $sale);
        $payload = [
            'invoice_no' => $sale->invoice_no,
            'total' => $sale->total,
            'status' => $sale->status,
        ];
        $sale->delete();
        AuditLogger::log('sale.deleted', Sale::class, $sale->id, $payload);

        return redirect()->route('sales.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    public function invoice(Sale $sale)
    {
        $this->authorize('view', $sale);
        $sale->load(['customer', 'cashier', 'items']);
        $paymentLabel = $sale->status === 'paid' ? 'PAID' : 'UNPAID';
        $paymentMethodLabel = match ($sale->payment_method) {
            'cash' => 'Cash',
            'transfer' => 'Transfer',
            'qris' => 'QRIS',
            default => 'Lainnya',
        };
        $preferredLogoPath = public_path('images/logo-itechsol.png');
        $logoPath = file_exists($preferredLogoPath) ? $preferredLogoPath : null;
        if (!$logoPath) {
            $logoCandidates = glob(public_path('images/*.{png,jpg,jpeg,webp,svg}'), GLOB_BRACE) ?: [];
            if (!empty($logoCandidates)) {
                usort($logoCandidates, static fn ($a, $b) => filemtime($b) <=> filemtime($a));
                $logoPath = $logoCandidates[0];
            }
        }

        AuditLogger::log('sale.invoice_printed', Sale::class, $sale->id, [
            'invoice_no' => $sale->invoice_no,
            'payment_label' => $paymentLabel,
        ]);

        $pdf = Pdf::loadView('sales.invoice', compact('sale', 'paymentLabel', 'paymentMethodLabel', 'logoPath'))->setPaper('a4', 'portrait');

        return $pdf->stream($sale->invoice_no.'.pdf');
    }

    public function sendInvoiceEmail(Sale $sale): RedirectResponse
    {
        $this->authorize('view', $sale);
        $sale->load(['customer', 'cashier', 'items']);

        if (empty($sale->customer?->email)) {
            return back()->with('error', 'Email pelanggan belum tersedia. Lengkapi email pelanggan terlebih dahulu.');
        }

        $paymentLabel = $sale->status === 'paid' ? 'PAID' : 'UNPAID';
        $paymentMethodLabel = match ($sale->payment_method) {
            'cash' => 'Cash',
            'transfer' => 'Transfer',
            'qris' => 'QRIS',
            default => 'Lainnya',
        };

        try {
            Mail::to($sale->customer->email)->send(
                new SaleInvoiceMail($sale, $paymentLabel, $paymentMethodLabel)
            );

            AuditLogger::log('sale.invoice_emailed', Sale::class, $sale->id, [
                'invoice_no' => $sale->invoice_no,
                'customer_email' => $sale->customer->email,
            ]);

            return back()->with('success', 'Invoice berhasil dikirim ke email pelanggan.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Gagal kirim email invoice. Pastikan konfigurasi MAIL sudah benar.');
        }
    }

    public function sendInvoiceWhatsapp(Sale $sale): RedirectResponse
    {
        $this->authorize('view', $sale);
        $sale->load(['customer']);

        $whatsAppService = app(WhatsAppCloudApiService::class);
        $rawPhone = (string) ($sale->customer?->phone ?? '');
        $normalizedPhone = $whatsAppService->normalizePhone($rawPhone);

        if ($normalizedPhone === '') {
            return back()->with('error', 'Nomor WhatsApp pelanggan belum tersedia.');
        }

        $paymentLabel = $sale->status === 'paid' ? 'PAID' : 'UNPAID';
        $message = "Halo {$sale->customer?->name},\n";
        $message .= "Berikut invoice layanan i-TechSol.\n";
        $message .= "No Invoice: {$sale->invoice_no}\n";
        $message .= "Tanggal: {$sale->sale_date}\n";
        $message .= "Total: Rp " . number_format((float) $sale->total, 0, ',', '.') . "\n";
        $message .= "Status: {$paymentLabel}\n\n";
        $message .= "Terima kasih.";
        AuditLogger::log('sale.invoice_whatsapp_opened', Sale::class, $sale->id, [
            'invoice_no' => $sale->invoice_no,
            'customer_phone' => $normalizedPhone,
            'via' => 'wa_me_quick_send',
        ]);
        return redirect()->away('https://wa.me/' . $normalizedPhone . '?text=' . rawurlencode($message));
    }

    public function publicInvoice(Request $request, Sale $sale)
    {
        if (!$request->hasValidSignature()) {
            abort(403);
        }

        $sale->load(['customer', 'cashier', 'items']);
        $paymentLabel = $sale->status === 'paid' ? 'PAID' : 'UNPAID';
        $paymentMethodLabel = match ($sale->payment_method) {
            'cash' => 'Cash',
            'transfer' => 'Transfer',
            'qris' => 'QRIS',
            default => 'Lainnya',
        };

        $preferredLogoPath = public_path('images/logo-itechsol.png');
        $logoPath = file_exists($preferredLogoPath) ? $preferredLogoPath : null;
        if (!$logoPath) {
            $logoCandidates = glob(public_path('images/*.{png,jpg,jpeg,webp,svg}'), GLOB_BRACE) ?: [];
            if (!empty($logoCandidates)) {
                usort($logoCandidates, static fn ($a, $b) => filemtime($b) <=> filemtime($a));
                $logoPath = $logoCandidates[0];
            }
        }

        $pdf = Pdf::loadView('sales.invoice', compact('sale', 'paymentLabel', 'paymentMethodLabel', 'logoPath'))
            ->setPaper('a4', 'portrait');

        return $pdf->download($sale->invoice_no.'.pdf');
    }

    public function markPaid(Request $request, Sale $sale): RedirectResponse
    {
        $this->authorize('update', $sale);

        if ($sale->status === 'cancelled') {
            return back()->with('error', 'Transaksi CANCELLED tidak bisa diubah menjadi PAID.');
        }

        if ($sale->status === 'paid') {
            return back()->with('success', 'Transaksi sudah berstatus PAID.');
        }

        $validated = $request->validate([
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $paidAmount = (float) ($validated['paid_amount'] ?? $sale->total);
        if ($paidAmount < (float) $sale->total) {
            return back()->with('error', 'Nominal bayar tidak boleh kurang dari total transaksi.');
        }

        $sale->update([
            'status' => 'paid',
            'paid_amount' => $paidAmount,
            'change_amount' => max(0, $paidAmount - (float) $sale->total),
        ]);

        AuditLogger::log('sale.mark_paid', Sale::class, $sale->id, [
            'invoice_no' => $sale->invoice_no,
            'paid_amount' => $paidAmount,
            'total' => $sale->total,
        ]);

        return back()->with('success', 'Transaksi berhasil diubah menjadi PAID.');
    }

    public function cancel(Sale $sale): RedirectResponse
    {
        $this->authorize('update', $sale);

        if ($sale->status === 'cancelled') {
            return back()->with('success', 'Transaksi sudah berstatus CANCELLED.');
        }

        $sale->update([
            'status' => 'cancelled',
        ]);

        AuditLogger::log('sale.cancelled', Sale::class, $sale->id, [
            'invoice_no' => $sale->invoice_no,
            'total' => $sale->total,
        ]);

        return back()->with('success', 'Invoice berhasil di-cancel.');
    }

    private function generateInvoiceNo(): string
    {
        $today = now()->format('Ymd');
        $lastSale = Sale::whereDate('created_at', now()->toDateString())
            ->latest('id')
            ->first();

        $nextNumber = 1;
        if ($lastSale !== null && preg_match('/(\d{4})$/', $lastSale->invoice_no, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return sprintf('INV-IT-%s-%04d', $today, $nextNumber);
    }
}
