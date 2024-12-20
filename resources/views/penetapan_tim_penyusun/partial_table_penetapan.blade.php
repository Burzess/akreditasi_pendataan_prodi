<tbody>
    @foreach ($timPenyusuns as $tim)
        <tr>
            <td style="text-align:center">{{ $loop->iteration + (($timPenyusuns->currentPage() - 1) * $timPenyusuns->perPage()) }}</td>
            <td>{{ $tim->nama_PIC }}</td>
            <td>{{ $tim->kriteria }}</td>
            <td>{{ $tim->surat_tugas }}</td>
            <td>{{ $tim->created_by }}</td>
            <td>{{ $tim->created_by }}</td>
            <td>
                <a href="{{ route('penetapan_tim_penyusun.edit', $tim->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('penetapan_tim_penyusun.destroy', $tim->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </td>
        </tr>
    @endforeach
</tbody>
