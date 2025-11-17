@extends('layouts.app')

@section('title', 'History - Canned Wallet')

@section('content')
<div class="container-xxl">
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-2"><i class="fas fa-history"></i> Riwayat Transaksi</h2>
            <p class="text-muted">Semua aktivitas: topup, tukar poin, dan penggunaan voucher</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="historyTable">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Nominal / Poin</th>
                            <th>Kode</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td colspan="5" class="text-center text-muted">Memuat...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    fetch('{{ route('history.data') }}')
        .then(r => r.json())
        .then(res => {
            const tbody = document.querySelector('#historyTable tbody');
            tbody.innerHTML = '';
            if (!res.success || res.data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted">Belum ada riwayat</td></tr>';
                return;
            }

            res.data.forEach(row => {
                const tr = document.createElement('tr');
                const typeMap = {
                    'topup': 'Top Up',
                    'redeem_points': 'Tukar Poin',
                    'voucher_used': 'Gunakan Voucher',
                    'purchase': 'Pembelian',
                };
                const typeLabel = typeMap[row.type] || row.type;

                tr.innerHTML = `
                    <td>${row.date}</td>
                    <td>${typeLabel}</td>
                    <td>${row.amount !== null ? 'Rp ' + Number(row.amount).toLocaleString('id-ID') : row.amount}</td>
                    <td>${row.code ?? '-'}</td>
                    <td>${row.description ?? ''}</td>
                `;
                tbody.appendChild(tr);
            });
        })
        .catch(err => {
            console.error(err);
            const tbody = document.querySelector('#historyTable tbody');
            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-danger">Gagal memuat riwayat</td></tr>';
        });
});
</script>
@endsection
