@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Vulnerability Database</h3>
    <div class="card p-3">
        <table class="table table-sm">
            <thead><tr><th>CVE</th><th>Title</th><th>CVSS</th><th>Severity</th><th></th></tr></thead>
            <tbody>
                @foreach($vulnerabilities as $v)
                <tr>
                    <td>{{ $v->cve_id }}</td>
                    <td><a href="{{ route('vulnerabilities.show', $v) }}">{{ $v->title }}</a></td>
                    <td>{{ $v->cvss }}</td>
                    <td>{{ $v->severity }}</td>
                    <td></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        {{ $vulnerabilities->links() }}
    </div>
</div>
@endsection
