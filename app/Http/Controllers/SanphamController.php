<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\sanpham;

class SanphamController extends Controller
{
    public function index()
    {
        $sanpham = sanpham::paginate(10);
        return view('sanpham.index', compact('sanpham'));
    }

    public function create()
    {
        return view('sanpham.create');
    }

    public function store(Request $request)
    {
        sanpham::create($request->all());
        return redirect()->route('sanpham.index');
    }

    public function edit($id)
    {
        $sanpham = sanpham::findOrFail($id);
        return view('sanpham.edit', compact('sanpham'));
    }

    public function update(Request $request, $id)
    {
        $sanpham = sanpham::findOrFail($id);
        $sanpham->update($request->all());
        return redirect()->route('sanpham.index');
    }

    public function destroy($id)
    {
        sanpham::findOrFail($id)->delete();
        return redirect()->route('sanpham.index');
    }

    public function trash()
    {
        $sanpham = sanpham::onlyTrashed()->get();
        return view('sanpham.trash', compact('sanpham'));
    }

    public function restore($id)
    {
        Customer::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('sanpham.trash');
    }

    public function forceDelete($id)
    {
        Customer::withTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('sanpham.trash');
    }
}


