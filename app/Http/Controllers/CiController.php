<?php

namespace App\Http\Controllers;

use App\Models\Ci;
use Illuminate\Http\Request;

class CiController extends Controller
{
    public function index()
    {
        $cis = Ci::with('asset')->orderBy('ci_tag')->paginate(50);
        return view('cmdb.cis.index', compact('cis'));
    }

    public function create()
    {
        return view('cmdb.cis.create');
    }

    public function show(Ci $ci)
    {
        $ci->load('asset','relationships.related');
        return view('cmdb.cis.show', compact('ci'));
    }

    public function edit(Ci $ci)
    {
        return view('cmdb.cis.edit', compact('ci'));
    }

    public function update(Ci $ci)
    {
        $data = request()->validate([
            'ci_tag' => 'required|string',
            'name' => 'required|string',
            'ci_type' => 'nullable|string',
            'description' => 'nullable|string',
            'attributes' => 'nullable',
        ]);
        $ci->update($data + ['attributes' => request()->input('attributes')]);
        return redirect()->route('cmdb.cis.show', $ci)->with('success','CI updated');
    }

    public function destroy(Ci $ci)
    {
        $ci->delete();
        return redirect()->route('cmdb.cis.index')->with('success','CI deleted');
    }

    public function store()
    {
        $data = request()->validate([
            'asset_id' => 'required|exists:assets,id',
            'ci_tag' => 'nullable|string',
            'name' => 'nullable|string',
            'ci_type' => 'nullable|string',
        ]);
        $asset = \App\Models\Asset::findOrFail($data['asset_id']);
        $ciTag = $data['ci_tag'] ?? ($asset->asset_tag . '-CI');
        $ci = Ci::create(['ci_tag' => $ciTag, 'name' => $data['name'] ?? $asset->name ?? $asset->asset_tag, 'ci_type' => $data['ci_type'] ?? null, 'asset_id' => $asset->id]);
        return redirect()->route('cmdb.cis.show', $ci)->with('success','CI created and linked to asset');
    }
}
