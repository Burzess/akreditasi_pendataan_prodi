<tbody>
    @foreach ($pembagian_tugas as $tugas)
        <tr>
            <td style="text-align:center">{{ $loop->iteration + (($pembagian_tugas->currentPage() - 1) * $pembagian_tugas->perPage()) }}</td>
            <td>{{ $tugas->nama_PIC }}</td>
            <td>{{ $tugas->nama_anggota }}</td>
            <td>{{ $tugas->kriteria_tugas }}</td>
            <td>
                <a href="{{ route('pembagian_tugas.edit', $tugas->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('pembagian_tugas.destroy', $tugas->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody>
