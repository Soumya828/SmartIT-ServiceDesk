@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>CI Relationships</h3>
    <div class="card mt-3 p-3">
            <form method="POST" action="{{ route('cmdb.relationships.store') }}" class="mb-3 row g-2">
                @csrf
                <div class="col-md-4">
                    <select name="ci_id" class="form-select">
                        <option value="">Select CI</option>
                        @foreach(App\Models\Ci::orderBy('ci_tag')->get() as $ci)
                            <option value="{{ $ci->id }}">{{ $ci->ci_tag }} — {{ $ci->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="related_ci_id" class="form-select">
                        <option value="">Related CI</option>
                        @foreach(App\Models\Ci::orderBy('ci_tag')->get() as $ci)
                            <option value="{{ $ci->id }}">{{ $ci->ci_tag }} — {{ $ci->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3"><input name="relationship_type" class="form-control" placeholder="Relationship (e.g. depends_on)"></div>
                <div class="col-md-1"><button class="btn btn-primary">Add</button></div>
            </form>

            <ul>
                @foreach($relationships as $r)
                    <li>
                        <a href="{{ route('cmdb.cis.show', $r->ci) }}">{{ $r->ci->ci_tag }}</a>
                        — {{ $r->relationship_type ?? 'related' }} → <a href="{{ route('cmdb.cis.show', $r->related) }}">{{ $r->related->ci_tag }}</a>
                        <form method="POST" action="{{ route('cmdb.relationships.destroy', $r) }}" class="d-inline-block ms-2">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Remove</button>
                        </form>
                    </li>
                @endforeach
            </ul>
    </div>
</div>
@endsection
