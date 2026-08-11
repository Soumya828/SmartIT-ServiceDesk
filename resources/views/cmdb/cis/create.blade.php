@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Create CI</h3>
    <form method="POST" action="{{ route('cmdb.cis.store') }}">
        @csrf
        <div class="card p-3">
            <div class="row g-2">
                <div class="col-md-4"><input name="ci_tag" class="form-control" placeholder="CI Tag" required></div>
                <div class="col-md-4"><input name="name" class="form-control" placeholder="Name" required></div>
                <div class="col-md-3"><input name="ci_type" class="form-control" placeholder="Type"></div>
                <div class="col-md-1"><button class="btn btn-primary">Create</button></div>
            </div>
        </div>
    </form>
</div>
@endsection
