<h2>Edit Data Mahasiswa</h2>

<form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    {{-- Tidak pakai @method('PUT') karena route update menggunakan POST --}}

    <label>Nama:</label><br>
    <input type="text" name="nama" value="{{ $mahasiswa->nama }}"><br><br>

    <label>NIM:</label><br>
    <input type="text" name="nim" value="{{ $mahasiswa->nim }}"><br><br>

    <label>Semester:</label><br>
    <input type="text" name="semester" value="{{ $mahasiswa->semester }}"><br><br>

    <label>Foto:</label><br>
    <input type="file" name="foto"><br><br>

    @if($mahasiswa->foto)
        <img src="{{ asset('storage/'.$mahasiswa->foto) }}" width="60"><br><br>
    @endif

    <button type="submit">Update</button>
</form>
