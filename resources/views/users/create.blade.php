@extends('layouts.app')
@section('title', 'Create user')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Users</div>
        <h1>Create user</h1>
    </div>
    <div class="report-actions">
        <a href="{{ route('users.index') }}" class="btn btn-light">Back</a>
    </div>
</div>

<div class="report-paper">
    @if($errors->any())
        <div class="alert alert-danger">
            <p><strong>There were some problems with your input:</strong></p>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Employee number</label>
                <input name="employee_number" class="form-control" value="{{ old('employee_number') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Full name</label>
                <input name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input name="email" type="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input name="phone" class="form-control" value="{{ old('phone') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Department</label>
                <select name="department_id" class="form-select">
                    <option value="">Select</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" @selected(old('department_id') == $d->id)>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Location</label>
                <select name="location_id" class="form-select">
                    <option value="">Select</option>
                    @foreach($locations as $l)
                        <option value="{{ $l->id }}" @selected(old('location_id') == $l->id)>{{ $l->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Role</label>
                <select name="role" class="form-select">
                    <option value="">Select</option>
                    @foreach($roles as $r)
                        <option value="{{ $r->name }}" @selected(old('role') == $r->name)>{{ $r->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Password</label>
                <input name="password" type="password" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Confirm password</label>
                <input name="password_confirmation" type="password" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-select">
                    <option value="1" @selected(old('is_active', '1') === '1')>Active</option>
                    <option value="0" @selected(old('is_active') === '0')>Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-3"><button class="btn btn-primary">Create user</button></div>
    </form>
</div>
@endsection
