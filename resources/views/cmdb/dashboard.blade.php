@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>CMDB Dashboard</h3>
    <div class="row g-3">
        <div class="col-md-3"><div class="card p-3"><h6>CIs</h6><div class="display-6">{{ $ciCount }}</div></div></div>
        <div class="col-md-9">
            <div class="card p-3">
                <h6>Recent CIs</h6>
                <ul>
                    @foreach($recent as $c)<li><a href="{{ route('cmdb.cis.show', $c) }}">{{ $c->ci_tag }} — {{ $c->name }}</a></li>@endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
