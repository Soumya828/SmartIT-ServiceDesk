<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserManagementController extends Controller
{
    public function dashboard()
    {
        $total = User::count();
        $active = User::where('status', 'active')->count();
        $inactive = User::where('status', 'inactive')->count();
        $locked = User::where('is_locked', true)->count();
        $administrators = User::role('Super Admin')->count();
        $itEngineers = User::role('IT Support Engineer')->count();
        $assetManagers = User::role('Asset Manager')->count();
        $endUsers = User::role('End User')->count();

        return view('users.dashboard', compact(
            'total', 'active', 'inactive', 'locked', 'administrators', 'itEngineers', 'assetManagers', 'endUsers'
        ));
    }

    public function index(Request $request)
    {
        $query = User::with(['department', 'location']);

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('username', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('name', 'like', "%{$q}%");
            });
        }

        $users = $query->orderBy('name')->paginate(20)->withQueryString();

        $departments = Department::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();

        return view('users.index', compact('users', 'departments', 'locations'));
    }

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $roles = \App\Models\Role::orderBy('name')->get();
        return view('users.create', compact('departments', 'locations', 'roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'nullable|string|unique:users,employee_id',
            'name' => 'required|string|max:200',
            'username' => 'required|string|max:100|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'mobile' => 'nullable|string|max:30',
            'department_id' => 'nullable|exists:departments,id',
            'location_id' => 'nullable|exists:locations,id',
            'role' => 'nullable|string',
            'password' => 'required|string|min:8|confirmed',
            'status' => 'required|in:active,inactive',
        ]);

        $user = User::create([
            'employee_id' => $data['employee_id'] ?? null,
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'mobile' => $data['mobile'] ?? null,
            'department_id' => $data['department_id'] ?? null,
            'location_id' => $data['location_id'] ?? null,
            'password' => Hash::make($data['password']),
            'status' => $data['status'] ?? 'active',
        ]);

        if (! empty($data['role'])) {
            $user->assignRole($data['role']);
        }

        return redirect()->route('users.index')->with('success', 'User created.');
    }

    public function show(User $user)
    {
        $user->load(['department', 'location', 'roles', 'assignedAssets', 'requestedTickets']);

        $assignedAssets = $user->assignedAssets()->with('hardwareDetail')->get();
        $openTickets = $user->requestedTickets()
            ->whereHas('status', fn ($query) => $query->whereIn('name', ['New', 'In Progress', 'Pending']))
            ->count();
        $closedTickets = $user->requestedTickets()
            ->whereHas('status', fn ($query) => $query->whereIn('name', ['Resolved', 'Closed']))
            ->count();

        return view('users.show', compact('user', 'assignedAssets', 'openTickets', 'closedTickets'));
    }

    public function edit(User $user)
    {
        $departments = Department::orderBy('name')->get();
        $locations = Location::orderBy('name')->get();
        $roles = \App\Models\Role::orderBy('name')->get();
        return view('users.edit', compact('user', 'departments', 'locations', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'employee_id' => "nullable|string|unique:users,employee_id,{$user->id}",
            'name' => 'required|string|max:200',
            'username' => "required|string|max:100|unique:users,username,{$user->id}",
            'email' => "required|email|unique:users,email,{$user->id}",
            'mobile' => 'nullable|string|max:30',
            'department_id' => 'nullable|exists:departments,id',
            'location_id' => 'nullable|exists:locations,id',
            'role' => 'nullable|string',
            'password' => 'nullable|string|min:8|confirmed',
            'status' => 'required|in:active,inactive',
        ]);

        $user->update([
            'employee_id' => $data['employee_id'] ?? null,
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'mobile' => $data['mobile'] ?? null,
            'department_id' => $data['department_id'] ?? null,
            'location_id' => $data['location_id'] ?? null,
            'status' => $data['status'] ?? 'active',
        ]);

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
            $user->save();
        }

        if (! empty($data['role'])) {
            $user->syncRoles([$data['role']]);
        }

        return redirect()->route('users.show', $user)->with('success', 'User updated.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User removed.');
    }

    public function import(Request $request)
    {
        // Placeholder: bulk CSV import
        return back()->with('info', 'Import endpoint not implemented yet.');
    }

    public function export(Request $request)
    {
        $filename = 'users-' . now()->format('YmdHis') . '.csv';

        return new StreamedResponse(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Employee ID', 'Username', 'Full Name', 'Email', 'Mobile', 'Department', 'Location', 'Role', 'Status']);

            User::with(['department', 'location', 'roles'])
                ->orderBy('id')
                ->chunk(100, function ($users) use ($handle) {
                    foreach ($users as $u) {
                        fputcsv($handle, [
                            $u->employee_id,
                            $u->username,
                            $u->name,
                            $u->email,
                            $u->mobile,
                            $u->department?->name,
                            $u->location?->name,
                            $u->roles->pluck('name')->join('|'),
                            $u->status,
                        ]);
                    }
                });

            fclose($handle);
        }, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
