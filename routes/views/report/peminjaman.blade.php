<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Peminjaman Buku</title>
</head>
<body>

<h2>📚 Laporan Peminjaman Buku</h2>
<p>Dicetak pada: {{ date('d-m-Y H:i') }}</p>

<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Peminjam</th>
            <th>Buku</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($peminjamans as $index => $p)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $p->user->name }}</td>
            <td>{{ $p->buku->judul }}</td>
            <td>{{ $p->tanggal_pinjam }}</td>
            <td>{{ $p->tanggal_kembali ?? '-' }}</td>
            <td class="{{ $p->status == 'dipinjam' ? 'badge-pinjam' : 'badge-kembali' }}">
                {{ ucfirst($p->status) }}
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" style="text-align:center">Belum ada data peminjaman</td>
        </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>