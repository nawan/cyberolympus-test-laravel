<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        return view('customer.index');
    }

    public function getCustomers(Request $request)
    {
        $query = Customer::with('user');

        // Search
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('address', 'like', '%' . $search . '%')
                  ->orWhere('kelurahan', 'like', '%' . $search . '%')
                  ->orWhere('kecamatan', 'like', '%' . $search . '%')
                  ->orWhere('kota', 'like', '%' . $search . '%')
                  ->orWhere('provinsi', 'like', '%' . $search . '%')
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('first_name', 'like', '%' . $search . '%')
                         ->orWhere('last_name', 'like', '%' . $search . '%')
                         ->orWhere('phone', 'like', '%' . $search . '%');
                  });
            });
        }

        // Date Range Search (tanggal registrasi maps to user.created_at)
        if ($request->has('start_date') && $request->start_date != '' && $request->has('end_date') && $request->end_date != '') {
            $startDate = $request->start_date;
            $endDate = $request->end_date;
            $query->whereHas('user', function ($uq) use ($startDate, $endDate) {
                $uq->whereBetween(DB::raw('DATE(created_at)'), [$startDate, $endDate]);
            });
        }


        // Sorting (by name A-Z)
        $query->join('users', 'customer.id', '=', 'users.id')
              ->orderBy('users.first_name', 'asc');


        // Pagination
        $customers = $query->paginate(10);

        return response()->json($customers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:255',
            'password' => 'required|string|min:8',
            'address' => 'required|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => \Illuminate\Support\Facades\Hash::make($request->password),
                'account_role' => 'customer',
                'account_type' => 2, // Assuming a default account type for customer
            ]);

            $customer = new Customer([
                'id' => $user->id, // Link customer to user by ID
                'address' => $request->address,
                'kelurahan' => $request->kelurahan,
                'kecamatan' => $request->kecamatan,
                'kota' => $request->kota,
                'provinsi' => $request->provinsi,
                'kode_pos' => $request->kode_pos,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'no_rekening' => $request->no_rekening,
                'buku_rekening' => $request->buku_rekening,
                'referral_id' => $request->referral_id,
                'point' => $request->point,
                'default_address' => $request->default_address,
            ]);
            $customer->save(); // Save the customer

            DB::commit();
            return response()->json(['message' => 'Customer created successfully!', 'customer' => $customer], 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to create customer: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'required|string|max:255',
            'address' => 'required|string|max:500',
        ]);

        DB::beginTransaction();
        try {
            $customer = Customer::with('user')->findOrFail($id);
            $user = $customer->user;

            $user->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                // Password should be updated separately if needed
            ]);

            $customer->update([
                'address' => $request->address,
                'kelurahan' => $request->kelurahan,
                'kecamatan' => $request->kecamatan,
                'kota' => $request->kota,
                'provinsi' => $request->provinsi,
                'kode_pos' => $request->kode_pos,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'no_rekening' => $request->no_rekening,
                'buku_rekening' => $request->buku_rekening,
                'referral_id' => $request->referral_id,
                'point' => $request->point,
                'default_address' => $request->default_address,
            ]);

            DB::commit();
            return response()->json(['message' => 'Customer updated successfully!', 'customer' => $customer]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Failed to update customer: ' . $e->getMessage()], 500);
        }
    }

    public function show($id)
    {
        $customer = Customer::with('user')->findOrFail($id);
        return response()->json($customer);
    }
}
