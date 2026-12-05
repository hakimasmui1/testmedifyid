<?php

namespace App\Http\Controllers;

use App\Models\KategoriItems;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class KategoriItemsController extends Controller
{
    public function index()
    {
        return view('kategori_items.index.index');
    }

    public function search(Request $request)
    {
        $data_search = KategoriItems::query();

        if ($request->filled('kode')) {
            $data_search->where('kode', $request->kode);
        }

        if ($request->filled('nama')) {
            $data_search->where('nama', 'LIKE', '%' . $request->nama . '%');
        }

        $data_search = $data_search
            ->select('id', 'kode', 'nama')
            ->orderBy('id')
            ->get();

        return response()->json([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = KategoriItems::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('kategori_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = KategoriItems::where('kode', $kode)->first();

        return view('kategori_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        if ($method == 'new') {
            $data_item = new KategoriItems;
        } else {
            $data_item = KategoriItems::find($id);
            $kode = $data_item->kode;
        }

        $data_item->nama = $request->nama;
        $data_item->kode = $request->kode;
        $data_item->save();

        return redirect('kategori-items');
    }

    public function delete($id)
    {
        KategoriItems::find($id)->delete();
        return redirect('kategori-items');
    }

    public function printPdf($id)
    {
        // Ambil data kategori beserta relasi items (sesuaikan nama relasi di model)
        $kategori = KategoriItems::findOrFail($id);

        $pdf = Pdf::loadView('kategori_items.pdf.pdf', [
            'kategori' => $kategori,
            'tanggalCetak' => now()->format('d-m-Y H:i:s') // Waktu saat dicetak
        ]);

        // Set ukuran kertas (opsional)
        $pdf->setPaper('A4', 'portrait');

        // Download file PDF
        return $pdf->download('Detail-Kategori-' . $kategori->kode . '.pdf');
    }
}
