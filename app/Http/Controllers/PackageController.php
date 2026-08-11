<?php

namespace App\Http\Controllers;

use App\Models\SoftwarePackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PackageController extends Controller
{
    public function index()
    {
        $packages = SoftwarePackage::latest()->paginate(20);
        return view('deployments.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('deployments.packages.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['name'=>'required|string','version'=>'nullable|string','package'=>'required|file','notes'=>'nullable|string']);
        $path = $request->file('package')->store('packages');
        $data['file_path'] = $path;
        $data['uploaded_by'] = auth()->id();
        $pkg = SoftwarePackage::create($data);
        return redirect()->route('deployments.packages.index');
    }
}
