@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Edit CI</h3>
    <form method="POST" action="{{ route('cmdb.cis.update', $ci) }}">
        @csrf
        @method('PUT')
        <div class="card p-3">
            <div class="row g-2">
                <div class="col-md-3"><input name="ci_tag" class="form-control" value="{{ $ci->ci_tag }}" required></div>
                <div class="col-md-4"><input name="name" class="form-control" value="{{ $ci->name }}" required></div>
                <div class="col-md-3"><input name="ci_type" class="form-control" value="{{ $ci->ci_type }}"></div>
                <div class="col-md-2 text-end"><button class="btn btn-primary">Save</button></div>
            </div>
            <div class="mt-3"><textarea name="description" class="form-control" placeholder="Description">{{ $ci->description }}</textarea></div>
        </div>
    </form>
    <form method="POST" action="{{ route('cmdb.cis.destroy', $ci) }}" class="mt-2">
        @csrf
        @method('DELETE')
        <button class="btn btn-danger">Delete CI</button>
    </form>
</div>
@endsection
