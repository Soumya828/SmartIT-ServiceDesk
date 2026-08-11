@extends('layouts.app')
@section('title', 'M365 License Reports')
@section('content')
<div class="page-heading">
    <div><div class="eyebrow">License reporting</div><h1>Microsoft 365 Licenses</h1><p>Review subscribed SKUs and consumed license counts.</p></div>
</div>

<div class="panel"><div class="panel-header"><div><h2 class="panel-title">License inventory</h2><div class="panel-subtitle">Microsoft 365 subscription usage</div></div></div>
<div class="table-responsive"><table class="table report-table align-middle"><thead><tr><th>SKU</th><th>Enabled</th><th>Consumed</th><th>Available</th></tr></thead><tbody>@forelse($licenses as $license)<tr><td>{{ $license['skuPartNumber'] ?? '—' }}</td><td>{{ $license['prepaidUnits']['enabled'] ?? 0 }}</td><td>{{ $license['consumedUnits'] ?? 0 }}</td><td>{{ max(0, ($license['prepaidUnits']['enabled'] ?? 0) - ($license['consumedUnits'] ?? 0)) }}</td></tr>@empty<tr><td colspan="4" class="empty-state"><strong>No license SKUs found</strong><span>Verify Microsoft Graph subscription access.</span></td></tr>@endforelse</tbody></table></div></div>
@endsection
