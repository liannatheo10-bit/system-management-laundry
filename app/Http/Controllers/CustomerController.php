<?php

namespace App\Http\Controllers;

use App\Models\customer;
use App\Models\Customer as ModelsCustomer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('id', 'desc')->get();
        return view('customer.index', compact('customers'));
    }

    public function create()
    {
        return view('customer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'required|unique:customers,phone',
            'address'=> 'nullable|string',
        ]);

        Customer::create($request->only('name', 'phone', 'address'));

        return redirect()->route('customer.index')
            ->with('success', 'Pelanggan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $customers = Customer::findOrFail($id);
        return view('customer.edit', compact('customers'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'name'   => 'required|string|max:255',
            'phone'  => 'required|unique:customers,phone,' . $customer->id,
            'address'=> 'nullable|string',
        ]);

        $customer->update($request->only('name', 'phone', 'address'));

        return redirect()->route('customer.index')
            ->with('success', 'Pelanggan berhasil diperbarui');
    }

    public function destroy($id)
    {
        Customer::findOrFail($id)->delete();
        return redirect()->route('customer.index')->with('success', 'Pelanggan berhasil dihapus');
    }
}
