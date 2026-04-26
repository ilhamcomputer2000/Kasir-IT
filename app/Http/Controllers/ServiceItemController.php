<?php

namespace App\Http\Controllers;

use App\Models\ServiceItem;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServiceItemController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', ServiceItem::class);
        $allowedPerPage = [10, 25, 50, 100];
        $perPage = (int) request()->query('per_page', 10);
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $serviceItems = ServiceItem::latest()->paginate($perPage)->withQueryString();

        return view('service-items.index', compact('serviceItems', 'perPage'));
    }

    public function create(): View
    {
        $this->authorize('create', ServiceItem::class);
        return view('service-items.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', ServiceItem::class);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:service_items,code'],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:service,maintenance,other'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $serviceItem = ServiceItem::create($data);
        AuditLogger::log('service_item.created', ServiceItem::class, $serviceItem->id, $serviceItem->toArray());

        return redirect()->route('service-items.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(ServiceItem $serviceItem): View
    {
        $this->authorize('update', $serviceItem);
        return view('service-items.edit', compact('serviceItem'));
    }

    public function update(Request $request, ServiceItem $serviceItem): RedirectResponse
    {
        $this->authorize('update', $serviceItem);
        $data = $request->validate([
            'code' => ['required', 'string', 'max:30', 'unique:service_items,code,'.$serviceItem->id],
            'name' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:service,maintenance,other'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $serviceItem->update($data);
        AuditLogger::log('service_item.updated', ServiceItem::class, $serviceItem->id, $serviceItem->toArray());

        return redirect()->route('service-items.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(ServiceItem $serviceItem): RedirectResponse
    {
        $this->authorize('delete', $serviceItem);
        $payload = $serviceItem->toArray();
        $serviceItem->delete();
        AuditLogger::log('service_item.deleted', ServiceItem::class, (int) ($payload['id'] ?? 0), $payload);

        return redirect()->route('service-items.index')->with('success', 'Layanan berhasil dihapus.');
    }
}
