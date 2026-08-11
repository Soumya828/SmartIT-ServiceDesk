<?php

namespace App\Http\Controllers;

use App\Models\CiRelationship;
use Illuminate\Http\Request;

class RelationshipController extends Controller
{
    public function index()
    {
        $relationships = CiRelationship::with('ci','related')->paginate(50);
        return view('cmdb.relationships.index', compact('relationships'));
    }

    public function store()
    {
        $data = request()->validate([
            'ci_id' => 'required|exists:cis,id',
            'related_ci_id' => 'required|exists:cis,id',
            'relationship_type' => 'nullable|string',
        ]);
        if ($data['ci_id'] == $data['related_ci_id']) {
            return redirect()->back()->with('error','Cannot relate CI to itself');
        }
        CiRelationship::create($data);
        return redirect()->back()->with('success','Relationship created');
    }

    public function destroy(CiRelationship $relationship)
    {
        $relationship->delete();
        return redirect()->back()->with('success','Relationship removed');
    }

    public function map()
    {
        return view('cmdb.relationships.map');
    }

    public function graphData()
    {
        $cis = \App\Models\Ci::select(['id', 'ci_tag', 'name'])->cursor();
        $rels = CiRelationship::select(['id', 'ci_id', 'related_ci_id', 'relationship_type'])->cursor();

        $nodes = [];
        foreach ($cis as $c) {
            $nodes[] = ['data' => ['id' => 'ci_'.$c->id, 'label' => $c->ci_tag, 'name' => $c->name]];
        }

        $edges = [];
        foreach ($rels as $r) {
            $edges[] = ['data' => ['id' => 'rel_'.$r->id, 'source' => 'ci_'.$r->ci_id, 'target' => 'ci_'.$r->related_ci_id, 'type' => $r->relationship_type]];
        }

        return response()->json(['nodes' => collect($nodes)->values(), 'edges' => collect($edges)->values()]);
    }
}
