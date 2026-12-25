<label>Nama Siswa</label>
<input type="text" name="nama_siswa"
value="{{ old('nama_siswa', $siswa->nama_siswa ?? '') }}">
@error('nama_siswa') <div class="error">{{ $message }}</div> @enderror

<label>Nama Orang Tua</label>
<input type="text" name="nama_orang_tua"
value="{{ old('nama_orang_tua', $siswa->nama_orang_tua ?? '') }}">
@error('nama_orang_tua') <div class="error">{{ $message }}</div> @enderror

<label>Jenis Kelamin</label>
<select name="jenis_kelamin">
    <option value="">-- Pilih Jenis Kelamin --</option>
    @foreach(\App\Models\Siswa::JENIS_KELAMIN as $jenisKelamin)
        <option value="{{ $jenisKelamin }}" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == $jenisKelamin)>
            {{ $jenisKelamin }}
        </option>
    @endforeach
</select>
@error('jenis_kelamin') <div class="error">{{ $message }}</div> @enderror

<label>Umur</label>
<input type="number" name="umur"
value="{{ old('umur', $siswa->umur ?? '') }}">
@error('umur') <div class="error">{{ $message }}</div> @enderror

<label>Kelas</label>
<select name="kelas">
    <option value="">-- Pilih Kelas --</option>
    @foreach(\App\Models\Siswa::KELAS_OPTIONS as $kelas)
        <option value="{{ $kelas }}" @selected(old('kelas', $siswa->kelas ?? '') == $kelas)>
            {{ $kelas }}
        </option>
    @endforeach
</select>
@error('kelas') <div class="error">{{ $message }}</div> @enderror

<label>Nomor HP</label>
<input type="text" name="no_hp"
value="{{ old('no_hp', $siswa->no_hp ?? '') }}">
@error('no_hp') <div class="error">{{ $message }}</div> @enderror

<label>Alamat</label>
<textarea name="alamat" rows="4">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
@error('alamat') <div class="error">{{ $message }}</div> @enderror

<br>

<button type="submit" class="btn">Simpan Data</button>
<a href="{{ route('siswa.index') }}" class="btn btn-danger">Kembali</a>