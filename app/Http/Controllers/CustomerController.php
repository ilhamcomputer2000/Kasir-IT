<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Support\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Customer::class);
        $allowedPerPage = [10, 25, 50, 100];
        $perPage = (int) request()->query('per_page', 10);
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $customers = Customer::latest()->paginate($perPage)->withQueryString();

        return view('customers.index', compact('customers', 'perPage'));
    }

    public function create(): View
    {
        $this->authorize('create', Customer::class);
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Customer::class);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $customer = Customer::create($data);
        AuditLogger::log('customer.created', Customer::class, $customer->id, $customer->toArray());

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Customer $customer): View
    {
        $this->authorize('update', $customer);
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $this->authorize('update', $customer);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $customer->update($data);
        AuditLogger::log('customer.updated', Customer::class, $customer->id, $customer->toArray());

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $this->authorize('delete', $customer);
        $payload = $customer->toArray();
        $customer->delete();
        AuditLogger::log('customer.deleted', Customer::class, (int) ($payload['id'] ?? 0), $payload);

        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus.');
    }
}
