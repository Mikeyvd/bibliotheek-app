<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Loan;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        // Fetch all users, reservations, and loans
        $users = User::all();
        $loans = Loan::all();

        // Return the admin view with the fetched data
        return view('admin.index', compact('users', 'loans'));
    }

    public function edit(User $user)
    {
        return view('admin.edit', compact('user'));
    }

    public function update(Request $request, User $user, $id)
    {
        // Validate the request data
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phonenumber' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'role' => 'required|string|in:regular,admin', // Assuming 'role' can be either 'user' or 'admin'
        ]);
    
        // Find the user by ID and update their information
        $user = User::findOrFail($id);
        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phonenumber' => $request->phonenumber,
            'email' => $request->email,
            'role' => $request->role, // Update the user's role
        ]);
    
        // Redirect with a success message
        return redirect('admin/')->with('status', 'User updated successfully.');
    }
    


    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.index')->with('success', 'User deleted successfully.');
    }
}
