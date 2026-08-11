@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Upload Package</h3>
    <form method="POST" action="{{ route('deployments.packages.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="card p-3">
            <div class="mb-2"><input name="name" class="form-control" placeholder="Name" required></div>
            <div class="mb-2"><input name="version" class="form-control" placeholder="Version"></div>
            <div class="mb-2"><input type="file" name="package" class="form-control" required></div>
            <div class="mb-2"><textarea name="notes" class="form-control" placeholder="Notes"></textarea></div>
            <div class="text-end"><button class="btn btn-primary">Upload</button></div>
        </div>
    </form>
</div>
@endsection
