@extends('layouts.app')

@section('title', 'Transaction History - Canned Wallet')

@section('content')
<div class="container-xxl">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-3">
                <i class="fas fa-history text-danger"></i> Riwayat Transaksi
            </h1>
        </div>
    </div>

    <!-- Wallet Summary Card -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted small mb-2">Saldo Saat Ini</h6>
                    <h3 class="text-danger mb-0">{{ $wallet->formatted_balance }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted small mb-2">Total Top-up</h6>
                    <h3 class="text-success mb-0">Rp {{ number_format($wallet->total_topup, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted small mb-2">Total Pengeluaran</h6>
                    <h3 class="text-info mb-0">Rp {{ number_format($wallet->total_spent, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h6 class="text-muted small mb-2">Total Transaksi</h6>
                    <h3 class="mb-0">{{ $transactions->total() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Transactions Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header" style="background-color: #f8f9fa; border-bottom: 2px solid #FF6B6B;">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Transaksi</h5>
        </div>
        <div class="card-body p-0">
            @if($transactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Tanggal & Waktu</th>
                                <th>Tipe</th>
                                <th>Nominal</th>
                                <th>Saldo Sebelum</th>
                                <th>Saldo Sesudah</th>
                                <th>Keterangan</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr class="align-middle">
                                    <td>
                                        <small>{{ $transaction->created_at->format('d M Y') }}</small><br>
                                        <small class="text-muted">{{ $transaction->created_at->format('H:i') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($transaction->type) }}</span>
                                    </td>
                                    <td class="fw-bold text-success">{{ $transaction->formatted_amount }}</td>
                                    <td class="small">Rp {{ number_format($transaction->balance_before, 0, ',', '.') }}</td>
                                    <td class="small">Rp {{ number_format($transaction->balance_after, 0, ',', '.') }}</td>
                                    <td>
                                        <small class="text-muted">{{ $transaction->description ?? '-' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $transaction->status_color }}">
                                            {{ $transaction->status_label }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="p-4 d-flex justify-content-between align-items-center">
                    <div class="text-muted small">
                        Menampilkan {{ $transactions->firstItem() }} - {{ $transactions->lastItem() }} dari {{ $transactions->total() }} transaksi
                    </div>
                    <nav>
                        {{ $transactions->links('pagination::bootstrap-4') }}
                    </nav>
                </div>
            @else
                <div class="p-5 text-center">
                    <i class="fas fa-inbox text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3 mb-4">Belum ada transaksi</p>
                    <a href="{{ route('wallet.topup') }}" class="btn btn-danger">
                        <i class="fas fa-plus-circle me-2"></i> Top Up Sekarang
                    </a>
                </div>
            @endif
        </div>
    </div>

    <div class="mt-4 text-center">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>
</div>
@endsection
