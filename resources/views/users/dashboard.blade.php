@extends('layouts.app')
@section('title', 'Users Dashboard')
@section('content')
<div class="report-page-heading">
    <div>
        <div class="eyebrow">Users</div>
        <h1>User management</h1>
        <p>Overview of user accounts and roles.</p>
    </div>
    <div class="report-actions">
        <a href="{{ route('users.index') }}" class="btn btn-light">User list</a>
        <a href="{{ route('users.create') }}" class="btn btn-primary">Create user</a>
    </div>
</div>

<div class="report-card-grid">
    <div class="report-card"><span class="report-card-icon">👥</span><span><strong>{{ $total }}</strong><small>Total Users</small></span></div>
    <div class="report-card"><span class="report-card-icon">✅</span><span><strong>{{ $active }}</strong><small>Active Users</small></span></div>
    <div class="report-card"><span class="report-card-icon">⛔</span><span><strong>{{ $inactive }}</strong><small>Inactive Users</small></span></div>
    <div class="report-card"><span class="report-card-icon">🔒</span><span><strong>{{ $locked }}</strong><small>Locked Users</small></span></div>
    <div class="report-card"><span class="report-card-icon">⭐</span><span><strong>{{ $administrators }}</strong><small>Administrators</small></span></div>
    <div class="report-card"><span class="report-card-icon">🛠️</span><span><strong>{{ $itEngineers }}</strong><small>IT Engineers</small></span></div>
    <div class="report-card"><span class="report-card-icon">📦</span><span><strong>{{ $assetManagers }}</strong><small>Asset Managers</small></span></div>
    <div class="report-card"><span class="report-card-icon">👤</span><span><strong>{{ $endUsers }}</strong><small>End Users</small></span></div>
</div>
@endsection
