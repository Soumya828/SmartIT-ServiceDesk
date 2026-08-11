<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Asset;

class AssetQrController extends Controller
{
    public function show(Asset $asset)
    {
        $assetUrl = route('assets.show', $asset);
        $qrData = urlencode(route('assets.qr.lookup', ['asset_tag' => $asset->asset_tag]));
        return view('assets.qr.show', compact('asset', 'assetUrl', 'qrData'));
    }

    public function scanner()
    {
        return view('assets.qr.scanner');
    }

    public function lookup($asset_tag)
    {
        $asset = Asset::where('asset_tag', $asset_tag)->firstOrFail();
        return redirect()->route('assets.show', $asset);
    }

    public function bulkForm()
    {
        $assets = Asset::orderBy('asset_tag')->limit(200)->get();
        return view('assets.qr.bulk', compact('assets'));
    }

    public function bulkGenerate(Request $request)
    {
        $ids = $request->input('asset_ids', []);
        $assets = Asset::whereIn('id', $ids)->get();
        return view('assets.qr.print', compact('assets'));
    }

    public function print(Request $request)
    {
        $ids = $request->query('ids');
        $assets = [];
        if ($ids) {
            $idsArr = explode(',', $ids);
            $assets = Asset::whereIn('id', $idsArr)->get();
        }
        return view('assets.qr.print', compact('assets'));
    }
}
