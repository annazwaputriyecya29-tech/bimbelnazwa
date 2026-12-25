<label>Nama Orang Tua</label>
<input type="text"
       name="nama_orang_tua"
       value="{{ old('nama_orang_tua', $orangTua->nama_orang_tua ?? '') }}">

@error('nama_orang_tua')
<div class="error">{{ $message }}</div>
@enderror

<label>Nomor HP</label>
<input type="text"
       name="no_hp"
       value="{{ old('no_hp', $orangTua->no_hp ?? '') }}">

@error('no_hp')
<div class="error">{{ $message }}</div>
@enderror

<label>Pekerjaan</label>
<input type="text"
       name="pekerjaan"
       value="{{ old('pekerjaan', $orangTua->pekerjaan ?? '') }}">

@error('pekerjaan')
<div class="error">{{ $message }}</div>
@enderror

<label>Alamat</label>
<textarea name="alamat" rows="4">{{ old('alamat', $orangTua->alamat ?? '') }}</textarea>

@error('alamat')
<div class="error">{{ $message }}</div>
@enderror

<br>

<button type="submit" class="btn">
    Simpan Data
</button>

<a href="{{ route('orang-tua.index') }}" class="btn btn-danger">
    Kembali
</a>