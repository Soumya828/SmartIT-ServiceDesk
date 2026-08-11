@extends('layouts.app')
@section('title', 'Users')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Users</div>
        <h1>Users</h1>
        <p>Manage user accounts, bulk import, and role assignments.</p>
    </div>
    <div class="report-actions">
        <a href="{{ route('users.export') }}" class="btn btn-light">Export CSV</a>
        <a href="{{ route('users.create') }}" class="btn btn-primary">Create user</a>
        <a href="{{ route('roles.index') }}" class="btn btn-light">Roles</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('import_errors'))
    <div class="alert alert-warning">
        <p><strong>Import results</strong></p>
        <ul>
            @foreach(session('import_errors') as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="report-card-grid">
    <div class="report-card report-card--small">
        <h2>Import users</h2>
        <p>Upload a CSV file with columns: <code>name,email,phone,employee_number,department_id,location_id,role,is_active,password</code>.</p>
        <div class="alert alert-secondary mb-3">
            <p class="mb-1"><strong>Example CSV row</strong></p>
            <code>John Doe,john@example.com,555-1234,EMP-001,1,2,End User,1,Secret123</code>
        </div>
        <form method="POST" action="{{ route('users.import') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <input type="file" name="import_file" class="form-control" accept=".csv,.txt" required>
            </div>
            <button class="btn btn-primary">Import CSV</button>
        </form>
    </div>
</div>

<div class="report-filter">
    <form method="GET" action="{{ route('users.index') }}">
        <div>
            <label class="form-label">Search</label>
            <input name="q" class="form-control" value="{{ request('q') }}" placeholder="Name, email, employee number">
        </div>
        <div class="report-filter-actions">
            <button class="btn btn-filter" type="submit">Filter</button>
            <a href="{{ route('users.index') }}" class="clear-filter">Reset</a>
        </div>
    </form>
</div>

<div class="report-paper">
    <div class="table-responsive">
        <table class="table report-table align-middle">
            <thead>
                <tr>
                    <th>Employee #</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Department</th>
                    <th>Location</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->employee_number ?? '—' }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? '—' }}</td>
                        <td>{{ $user->department?->name ?? '—' }}</td>
                        <td>{{ $user->location?->name ?? '—' }}</td>
                        <td>{{ $user->roles->pluck('name')->first() ?? '—' }}</td>
                        <td>{{ $user->is_active ? 'Active' : 'Inactive' }}</td>
                        <td>
                            <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-light">View</a>
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-light">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="empty-state">
                            <strong>No users found</strong>
                            <span>Try widening your search or create a new user.</span>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $users->links() }}</div>
</div>
@endsection
