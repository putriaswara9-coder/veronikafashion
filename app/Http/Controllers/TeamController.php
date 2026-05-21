<?php

namespace App\Http\Controllers;

use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    // Public team page
    public function index()
    {
        $team = Team::all();
        return view('team.index', compact('team'));
    }

    // Admin team management - display
    public function adminIndex()
    {
        $team = Team::all();
        return view('admin.team.index', compact('team'));
    }

    // Admin team management - create page
    public function create()
    {
        return view('admin.team.create');
    }

    // Admin team management - store
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'position' => 'required|string|max:100',
            'icon' => 'required|string|max:50',
            'description' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('gambar'), $imageName);
            $validated['image'] = $imageName;
        }

        Team::create($validated);

        return redirect('/admin/team')->with('success', 'Anggota tim berhasil ditambahkan');
    }

    // Admin team management - edit page
    public function edit($id)
    {
        $member = Team::findOrFail($id);
        return view('admin.team.edit', ['member' => $member]);
    }

    // Admin team management - update
    public function update(Request $request, $id)
    {
        $member = Team::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'position' => 'required|string|max:100',
            'icon' => 'required|string|max:50',
            'description' => 'nullable|string|max:500',
            'email' => 'nullable|email|max:100',
            'phone' => 'nullable|string|max:20',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($member->image && file_exists(public_path('gambar/' . $member->image))) {
                unlink(public_path('gambar/' . $member->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('gambar'), $imageName);
            $validated['image'] = $imageName;
        }

        $member->update($validated);

        return redirect('/admin/team')->with('success', 'Anggota tim berhasil diperbarui');
    }

    // Admin team management - delete
    public function destroy($id)
    {
        $member = Team::findOrFail($id);

        // Delete image if exists
        if ($member->image && file_exists(public_path('gambar/' . $member->image))) {
            unlink(public_path('gambar/' . $member->image));
        }

        $member->delete();

        return redirect('/admin/team')->with('success', 'Anggota tim berhasil dihapus');
    }
}
