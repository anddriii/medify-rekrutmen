<form method="POST" enctype="multipart/form-data">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Barang</label>
        <input type="text" class="form-control" name="kode_barang" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" required value="{{ old('nama', $item->nama ?? '') }}">
        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label>Harga Beli</label>
        <input type="number" class="form-control @error('harga_beli') is-invalid @enderror" name="harga_beli" required value="{{ old('harga_beli', $item->harga_beli ?? '') }}">
        @error('harga_beli')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label>Laba (dalam persen)</label>
        <input type="number" class="form-control @error('laba') is-invalid @enderror" name="laba" required value="{{ old('laba', $item->laba ?? '') }}">
        @error('laba')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    @php $selected = old('supplier', $item->supplier ?? ''); @endphp
    <div class="form-group">
        <label>Supplier</label>
        <select class="form-control @error('supplier') is-invalid @enderror" required name="supplier">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Tokopaedi') selected @endif>Tokopaedi</option>
            <option @if($selected == 'Bukulapuk') selected @endif>Bukulapuk</option>
            <option @if($selected == 'TokoBagas') selected @endif>TokoBagas</option>
            <option @if($selected == 'E Commurz') selected @endif>E Commurz</option>
            <option @if($selected == 'Blublu') selected @endif>Blublu</option>
        </select>
        @error('supplier')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    @php $selected = old('jenis', $item->jenis ?? ''); @endphp
    <div class="form-group">
        <label>Jenis</label>
        <select class="form-control @error('jenis') is-invalid @enderror" required name="jenis">
            <option @if($selected == '') selected @endif value="">--Pilih--</option>
            <option @if($selected == 'Obat') selected @endif>Obat</option>
            <option @if($selected == 'Alkes') selected @endif>Alkes</option>
            <option @if($selected == 'Matkes') selected @endif>Matkes</option>
            <option @if($selected == 'Umum') selected @endif>Umum</option>
            <option @if($selected == 'ATK') selected @endif>ATK</option>
        </select>
        @error('jenis')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label>Foto</label>
        @if(!empty($item->foto))
        <div class="mb-1">
            <img src="{{asset('storage/'.$item->foto)}}" width="120" alt="">
        </div>
        @endif
        <input type="file" class="form-control @error('foto') is-invalid @enderror" name="foto" accept="image/*">
        @error('foto')<span class="invalid-feedback">{{ $message }}</span>@enderror
        <small class="text-muted">JPG/PNG, maksimal 2 MB.</small>
    </div>

    @php
        $kategori_list = $kategori_list ?? [];
        $kategori_checked = old('kategori', $kategori_selected ?? []);
    @endphp
    <div class="form-group">
        <label>Kategori</label>
        <div class="border rounded p-2 @error('kategori') border-danger @enderror" style="max-height: 160px; overflow-y: auto; background-color: #fff;">
            @forelse($kategori_list as $kategori)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="kategori[]" value="{{$kategori->id}}"
                    id="kategori-{{$kategori->id}}" @if(in_array($kategori->id, $kategori_checked)) checked @endif>
                <label class="form-check-label" for="kategori-{{$kategori->id}}">{{$kategori->nama}}</label>
            </div>
            @empty
            <small class="text-muted">Belum ada kategori. <a href="{{ url('kategori-items/form/new') }}">Buat kategori</a> dulu.</small>
            @endforelse
        </div>
        @error('kategori')<span class="d-block invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>
