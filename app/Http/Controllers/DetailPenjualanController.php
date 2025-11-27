<?php
namespace App\Http\Controllers;
use App\Models\DetailPenjualan;
use Illuminate\Http\Request;
class DetailPenjualanController extends Controller
{
    public function index()
    {
        $details = DetailPenjualan::all();
        return view('detailpenjualan.index', compact('details'));
    }
    public function create()
    {
        return view('detailpenjualan.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'DetailID' => 'required',
            'PenjualanID' => 'required',
            'ProdukID' => 'required',
            'JumlahProduk' => 'required|integer',
            'Subtotal' => 'required|numeric',
        ]);
        DetailPenjualan::create($request->all());
        return redirect()->route('detailpenjualan.index');
    }
    public function edit($id)
    {
        $detail = DetailPenjualan::findOrFail($id);
        return view('detailpenjualan.edit', compact('detail'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'DetailID' => 'required',
            'PenjualanID' => 'required',
            'ProdukID' => 'required',
            'JumlahProduk' => 'required|integer',
            'Subtotal' => 'required|numeric',
        ]);
        $detail = DetailPenjualan::findOrFail($id);
        $detail->update($request->all());
        return redirect()->route('detailpenjualan.index');
    }
    public function destroy($id)
    {
        $detail = DetailPenjualan::findOrFail($id);
        $detail->delete();

        return redirect()->route('detailpenjualan.index');
    }
}
