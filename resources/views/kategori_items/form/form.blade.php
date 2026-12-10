<form method="POST">
    @csrf
    @if($method == 'edit')
    <div class="form-group">
        <label>Kode Kategori</label>
        <input type="text" class="form-control" name="kode" required readonly value="{{$item->kode ?? ''}}">
    </div>
    @endif

    <div class="form-group">
        <label>Nama Kategori</label>
        <input type="text" class="form-control @error('nama') is-invalid @enderror" name="nama" required value="{{ old('nama', $item->nama ?? '') }}">
        @error('nama')<span class="invalid-feedback">{{ $message }}</span>@enderror
    </div>

    <button class="btn btn-primary mt-3">Submit</button>

</form>
