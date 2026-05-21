<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $customers = User::where('role', 'customer')->get();
        
        return view('users.index', [
            'customers' => $customers
        ]);
    }
    
    public function show($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        
        return view('users.show', [
            'customer' => $customer
        ]);
    }
    
    public function edit($id)
    {
        $customer = User::where('role', 'customer')->findOrFail($id);
        
        return view('users.edit', [
            'customer' => $customer
        ]);
    }
    
    public function update(Request $request, $id)
    {
        $customer = User::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email,' . $id,
            'phone' => 'nullable|string',
            'address' => 'nullable|string'
        ]);
        
        $customer->update($validated);
        
        return redirect('/users/' . $id)->with('success', 'Data pelanggan berhasil diperbarui');
    }
    
    public function destroy($id)
    {
        $customer = User::findOrFail($id);
        $customer->delete();
        
        return redirect('/users')->with('success', 'Pelanggan berhasil dihapus');
    }
}
