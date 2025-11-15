<h2>Data Mahasiswa</h2>
<a href="{{ route('mahasiswa.create') }}">Tambah Data</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>NIM</th>
        <th>Semester</th>
        <th>Foto</th>
        <th>Aksi</th>
    </tr>

    @foreach ($mahasiswa as $mhs)
    <tr>
        <td>{{ $mhs->id }}</td>
        <td>{{ $mhs->nama }}</td>
        <td>{{ $mhs->nim }}</td>
        <td>{{ $mhs->semester }}</td>
        <td>
            @if($mhs->foto)
                <img src="{{ asset('storage/'.$mhs->foto) }}" width="60">
            @endif
        </td>
        <td>

            <a href="{{ route('mahasiswa.edit', $mhs->id) }}">Edit</a>

            <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('POST') {{-- Karena route destroy kamu pakai POST --}}
                <button type="submit">Hapus</button>
            </form>

        </td>
    </tr>
    @endforeach
</table>
