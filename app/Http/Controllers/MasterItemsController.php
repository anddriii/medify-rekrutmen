<?php

namespace App\Http\Controllers;

use App\Models\KategoriItem;
use App\Models\MasterItem;
use Illuminate\Http\Request;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $kode = $request->kode;
        $nama = $request->nama;
        $hargamin = $request->hargamin;
        $hargamax = $request->hargamax;

        $data_search = MasterItem::query();

        if (!empty($kode)) $data_search = $data_search->where('kode', $kode);
        if (!empty($nama)) $data_search = $data_search->where('nama', 'LIKE', '%' . $nama . '%');
        if (!empty($hargamin)) $data_search = $data_search->where('harga_beli', '>=', $hargamin);
        if (!empty($hargamax)) $data_search = $data_search->where('harga_beli', '<=', $hargamax);

        $data_search = $data_search->select('kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier')->orderBy('id')->get();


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
            $item = MasterItem::find($id);
            if (!$item) {
                return redirect('master-items')->with('error', 'Item tidak ditemukan.');
            }
        }
        $data['item'] = $item;
        $data['method'] = $method;
        $data['kategori_list'] = KategoriItem::orderBy('nama')->get();
        $data['kategori_selected'] = $item ? $item->kategori->pluck('id')->toArray() : [];
        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $item = MasterItem::with('kategori')->where('kode', $kode)->first();
        if (!$item) {
            return redirect('master-items')->with('error', 'Item dengan kode ' . $kode . ' tidak ditemukan.');
        }

        $data['data'] = $item;
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        $request->validate([
            'nama' => 'required',
            'harga_beli' => 'required|numeric',
            'laba' => 'required|numeric',
            'supplier' => 'required',
            'jenis' => 'required',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'kategori' => 'nullable|array',
        ]);

        if ($method == 'new') {
            $data_item = new MasterItem;
            // max(id) termasuk yang soft-deleted -> kode tidak pernah duplikat
            $kode = MasterItem::withTrashed()->max('id');
            $kode = $kode + 1;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);
        } else {
            $data_item = MasterItem::find($id);
            if (!$data_item) {
                return redirect('master-items')->with('error', 'Item tidak ditemukan.');
            }
            $kode = $data_item->kode;
        }

        // ponytail: foto disimpan sebagai path relatif di disk 'public'; file lama tidak dihapus saat ganti
        if ($request->hasFile('foto')) {
            $data_item->foto = $request->file('foto')->store('foto', 'public');
        }

        $data_item->nama = $request->nama;
        $data_item->harga_beli = $request->harga_beli;
        $data_item->laba = $request->laba;
        $data_item->kode = $kode;
        $data_item->supplier = $request->supplier;
        $data_item->jenis = $request->jenis;
        $data_item->save();

        $data_item->kategori()->sync($request->kategori ?? []);

        return redirect('master-items')->with('success', 'Item berhasil disimpan.');
    }

    public function delete($id)
    {
        $item = MasterItem::find($id);
        if (!$item) {
            return redirect('master-items')->with('error', 'Item tidak ditemukan.');
        }

        $item->delete();

        return redirect('master-items')->with('success', 'Item berhasil dihapus.');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach($data as $item)
        {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100,1000000);
            $item->laba = rand(10,99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }

        return redirect('master-items')->with('success', 'Data berhasil diacak.');
    }

    public function exportExcel()
    {
        $data = MasterItem::with('kategori')->orderBy('id')->get();

        $header = ['No', 'Nama kategori', 'Nama Items', 'Nama supplier', 'Harga', 'Laba', 'Harga jual'];
        $rows = [];
        foreach ($data as $i => $item) {
            $rows[] = [
                $i + 1,
                $item->kategori->pluck('nama')->implode(', '),
                $item->nama,
                $item->supplier,
                (int) $item->harga_beli,
                (int) $item->laba,
                (int) round($item->harga_beli + $item->harga_beli * $item->laba / 100),
            ];
        }

        // .xlsx asli = arsip zip berisi XML. Tanpa library eksternal (ext-zip sudah ada).
        // ponytail: 7 kolom tetap -> kolom A..G, cukup chr(65+$c). Tambah kolom > 26 -> pakai helper kolom.
        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        foreach (array_merge([$header], $rows) as $r => $row) {
            $sheet .= '<row r="' . ($r + 1) . '">';
            foreach ($row as $c => $value) {
                $ref = chr(65 + $c) . ($r + 1);
                if (is_int($value)) {
                    $sheet .= '<c r="' . $ref . '"><v>' . $value . '</v></c>';
                } else {
                    $sheet .= '<c r="' . $ref . '" t="inlineStr"><is><t>'
                        . htmlspecialchars((string) $value, ENT_QUOTES | ENT_XML1, 'UTF-8')
                        . '</t></is></c>';
                }
            }
            $sheet .= '</row>';
        }
        $sheet .= '</sheetData></worksheet>';

        $path = tempnam(sys_get_temp_dir(), 'xlsx');

        $zip = new \ZipArchive;
        $zip->open($path, \ZipArchive::OVERWRITE);
        $zip->addFromString('[Content_Types].xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '</Types>');
        $zip->addFromString('_rels/.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>');
        $zip->addFromString('xl/workbook.xml',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"'
            . ' xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Master Items" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>');
        $zip->addFromString('xl/_rels/workbook.xml.rels',
            '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '</Relationships>');
        $zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
        $zip->close();

        return response()->download($path, 'master-items.xlsx')->deleteFileAfterSend(true);
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0,4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0,4);
        return $array[$random];
    }
}
