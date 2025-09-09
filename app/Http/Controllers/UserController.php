<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function showProfile()
    {
        // Retrieve the authenticated user
        $user = auth()->user();

        // Fetch loans and reservations separately
    $loans = Loan::where('user_id', $user->id)
    ->where('status', 'Active')
    ->get();

// Filter out reservations from loans collection
$reservations = $loans->filter(function ($loan) {
return !empty($loan->reservation_date);
});

// Remove reservations from loans collection
$loans = $loans->reject(function ($loan) {
return !empty($loan->reservation_date);
});

return view('user.profile', compact('user', 'loans', 'reservations'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('user.edit', compact('user'));
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user, $id)
    {
        $user = User::findOrFail($id);

        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->phonenumber = $request->phonenumber;
        $user->email = $request->email;
        $user->save();

        return redirect('profile/')->with('status', 'user updated!');
    }
}
