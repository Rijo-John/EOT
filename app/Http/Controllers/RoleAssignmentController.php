<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleAssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();
        
        // Filter by Active status by default
        if ($request->filled('status')) {
            $query->where('emp_status', $request->status);
        } else {
            $query->where('emp_status', 'Active');
        }
        
        // Apply other filters
        if ($request->filled('name')) {
            $query->where(function($q) use ($request) {
                $q->where('emp_name', 'like', '%' . $request->name . '%')
                  ->orWhere('first_name', 'like', '%' . $request->name . '%')
                  ->orWhere('last_name', 'like', '%' . $request->name . '%')
                  ->orWhere('username', 'like', '%' . $request->name . '%');
            });
        }
        
        if ($request->filled('branch')) $query->where('branch', $request->branch);
        if ($request->filled('designation')) $query->where('designation', $request->designation);
        if ($request->filled('practise')) $query->where('practise', $request->practise);

        $perPage = $request->get('per_page', 20);
        $perPage = in_array($perPage, [20, 50, 100]) ? $perPage : 20;
        $users = $query->orderBy('emp_name')->paginate($perPage);
        
        // Get filter options
        $branches = User::distinct()->pluck('branch')->filter()->sort()->values();
        $designations = User::distinct()->pluck('designation')->filter()->sort()->values();
        $practices = User::distinct()->pluck('practise')->filter()->sort()->values();
        $statuses = User::distinct()->pluck('emp_status')->filter()->sort()->values();
        $availableRoles = User::getAvailableRoles();
        
        return view('admin.roles.index', compact('users', 'branches', 'designations', 'practices', 'statuses', 'availableRoles', 'perPage'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'user_roles' => 'required|array',
            'user_roles.*' => 'nullable|string|in:Administrator,Management User,HR Manager,Recruitment Manager,Recruiter,Site HR'
        ]);

        try {
            DB::beginTransaction();
            foreach ($request->user_roles as $userId => $role) {
                User::where('id', $userId)->update(['role' => $role]);
            }
            DB::commit();
            return redirect()->route('admin.roles.index')->with('success', 'Roles updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('admin.roles.index')->with('error', 'Failed to update roles: '.$e->getMessage());
        }
    }
}



