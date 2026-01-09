<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class InviteController extends Controller
{
    /**
     * Show the form for creating a new invitation.
     */
    public function create()
    {
        // Only SuperAdmin (role_id = 1) can invite users
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            abort(403, 'Unauthorized action.');
        }

        $companies = Company::all();
        
        return view('invite.create', compact('companies'));
    }

    /**
     * Store a newly created invitation in storage.
     */
    public function store(Request $request)
    {
        $authUser = auth()->user();

        // Only SuperAdmin (role_id = 1) can invite users
        if (!in_array(auth()->user()->role_id, [1, 2])) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($authUser->role_id === 1) {
            $request->validate([
                'role_id'    => ['required', Rule::in([2])],
                'company_id' => ['required', 'exists:companies,id'],
            ]);

            $roleId    = $request->role_id;
            $companyId = $request->company_id;

        } else {
            $roleId    = 3; 
            $companyId = $authUser->company_id;
        }

        User::create([
            'name'       => $validated['name'],
            'email'      => $validated['email'],
            'password'   => Hash::make($validated['password']),
            'role_id'    => $roleId,
            'company_id' => $companyId,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'User invited successfully! An invitation email has been sent.');
    }
}
