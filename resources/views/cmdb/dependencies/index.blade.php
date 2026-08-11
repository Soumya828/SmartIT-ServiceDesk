@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>CI Dependencies</h3>
    <div class="card mt-3 p-3">
        <p>Select a CI to view dependency graph:</p>
        <ul>
            @foreach($cis as $ci)
                <li><a href="{{ route('cmdb.dependencies.show', $ci) }}">{{ $ci->ci_tag }} — {{ $ci->name }}</a></li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
