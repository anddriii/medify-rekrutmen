<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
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
        $kode = $request->kode;
        $nama = $request->nama;

        $data_search = KategoriItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', 'LIKE', '%' . $kode . '%');
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');

        $data_search = $data_search->withCount('items')->orderBy('id')->get();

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
            $item = KategoriItem::find($id);
            if (!$item) {
                return redirect('kategori-items')->with('error', 'Kategori tidak ditemukan.');
            }
        }
        $data['item'] = $item;
        $data['method'] = $method;
        return view('kategori_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $item = KategoriItem::with('items')->where('kode', $kode)->first();
        if (!$item) {
            return redirect('kategori-items')->with('error', 'Kategori dengan kode ' . $kode . ' tidak ditemukan.');
        }

        $data['data'] = $item;
        return view('kategori_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'nama' => 'required',
        ]);

        if ($method == 'new') {
            $data_item = new KategoriItem;
            // max(id) termasuk yang soft-deleted, jadi kode tidak pernah nabrak
            $kode = KategoriItem::withTrashed()->max('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = KategoriItem::find($id);
            if (!$data_item) {
                return redirect('kategori-items')->with('error', 'Kategori tidak ditemukan.');
            }
            $kode = $data_item->kode;
        }

        $data_item->kode = $kode;
        $data_item->nama = $request->nama;
        $data_item->save();

        return redirect('kategori-items')->with('success', 'Kategori berhasil disimpan.');
    }

    public function delete($id)
    {
        $item = KategoriItem::find($id);
        if (!$item) {
            return redirect('kategori-items')->with('error', 'Kategori tidak ditemukan.');
        }

        $item->items()->detach();
        $item->delete();

        return redirect('kategori-items')->with('success', 'Kategori berhasil dihapus.');
    }

    public function printPdf($kode)
    {
        $item = KategoriItem::with('items')->where('kode', $kode)->first();
        if (!$item) {
            return redirect('kategori-items')->with('error', 'Kategori dengan kode ' . $kode . ' tidak ditemukan.');
        }

        $data['data'] = $item;
        $data['printed_at'] = now();

        $pdf = Pdf::loadView('kategori_items.pdf.print', $data);
        return $pdf->download('kategori-' . $kode . '.pdf');
    }
}
