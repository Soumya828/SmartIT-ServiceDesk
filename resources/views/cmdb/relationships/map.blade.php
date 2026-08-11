@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3>Relationship Map</h3>
    <div class="card mt-3 p-0">
        <div id="cy" style="width:100%;height:600px"></div>
    </div>
    <p class="mt-2"><a href="{{ route('cmdb.relationships.index') }}">Back to relationships</a></p>
</div>

@push('scripts')
<script src="https://unpkg.com/cytoscape@3.22.0/dist/cytoscape.min.js"></script>
<script>
fetch('{{ route('cmdb.relationships.graph') }}')
    .then(r => r.json())
    .then(data => {
        const elements = [];
        data.nodes.forEach(n => elements.push(n));
        data.edges.forEach(e => elements.push(e));
        const cy = cytoscape({ container: document.getElementById('cy'), elements: elements, style: [
            { selector: 'node', style: { 'label': 'data(label)', 'text-valign': 'center', 'color': '#000', 'background-color': '#78c' } },
            { selector: 'edge', style: { 'width': 2, 'line-color': '#888', 'target-arrow-color': '#888', 'target-arrow-shape': 'triangle' } }
        ], layout: { name: 'cose' } });
        cy.on('tap', 'node', function(evt){ const node = evt.target; window.location = '/cmdb/cis/'+node.data('id').replace('ci_',''); });
    });
</script>
@endpush

@endsection
