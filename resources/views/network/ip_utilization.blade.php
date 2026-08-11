@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>IP Utilization Report</h3>
    <div class="card mt-3 p-3">
        <table class="table table-sm">
            <thead><tr><th>Subnet (/24)</th><th>Devices</th></tr></thead>
            <tbody>
                @foreach($devices as $d)
                <tr>
                    <td>{{ $d->subnet }}</td>
                    <td>{{ $d->cnt }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
