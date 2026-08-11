@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Network Discovery</h3>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Discovered devices</h5>
                <div class="display-6">{{ $deviceCount }}</div>
                <a href="{{ route('network.discovered.index') }}" class="btn btn-sm btn-light mt-2">View devices</a>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card p-3">
                <h5>Start a scan</h5>
                <form method="POST" action="{{ route('network.scan.start') }}">
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-6"><input name="range" class="form-control" placeholder="e.g. 192.168.1.0/24" required></div>
                        <div class="col-md-4"><input name="name" class="form-control" placeholder="Scan name (optional)"></div>
                        <div class="col-md-2"><button class="btn btn-primary">Start</button></div>
                    </div>
                </form>
                <hr>
                <h6>Recent scans</h6>
                <ul>
                    @foreach($latestScans as $s)
                        <li>{{ $s->name ?? $s->range }} — {{ $s->created_at->diffForHumans() }} ({{ $s->results_count }} results)</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
