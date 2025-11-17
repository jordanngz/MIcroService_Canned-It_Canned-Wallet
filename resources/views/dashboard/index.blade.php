@extends('layouts.app')

@section('title', 'Dashboard - Canned Wallet')

@section('content')
<div class="container-xxl">
    <!-- Header with Welcome Message -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">
                    <i class="fas fa-home text-danger"></i> Dashboard
                </h1>
                <p class="text-muted mb-0">Selamat datang, <strong>{{ Auth::user()->name }}</strong></p>
            </div>
        </div>
    </div>

    <!-- Main Stats Cards -->
    <div class="row mb-4">
        <!-- Wallet Balance Card -->
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #FF6B6B 0%, #FF8E8E 100%); color: white; border: none;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white mb-0">💰 Saldo Wallet</h6>
                        </div>
                        <i class="fas fa-wallet text-white" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="text-danger mb-2">{{ 'Rp ' . number_format($wallet->balance, 0, ',', '.') }}</h3>
                    <p class="text-muted small mb-3">
                        Total Top-up: <strong class="text-dark">Rp {{ number_format($wallet->total_topup, 0, ',', '.') }}</strong>
                    </p>
                    <a href="{{ route('wallet.topup') }}" class="btn btn-danger btn-sm w-100">
                        <i class="fas fa-plus-circle me-2"></i> Top Up Sekarang
                    </a>
                </div>
            </div>
        </div>

        <!-- Loyalty Points Card -->
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #FFD93D 0%, #FFE082 100%); color: #333; border: none;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="mb-0" style="color: #333;">⭐ Loyalty Points</h6>
                        </div>
                        <i class="fas fa-star" style="font-size: 1.5rem; color: #FFD93D;"></i>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="mb-2" style="color: #FFD93D;">{{ $loyaltyPoints->total_points ?? 0 }}</h3>
                    <p class="text-muted small mb-3">
                        Tier: <span class="badge" style="background: linear-gradient(135deg, #FFD93D 0%, #FFE082 100%); color: #333;">
                            {{ $loyaltyPoints->getTierName() ?? 'Bronze' }}
                        </span>
                    </p>
                    <a href="{{ route('loyalty.index') }}" class="btn btn-warning btn-sm w-100">
                        <i class="fas fa-gift me-2"></i> Lihat Benefits
                    </a>
                </div>
            </div>
        </div>

        <!-- Vouchers Card -->
        <div class="col-lg-4 col-md-6 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background: linear-gradient(135deg, #6C5CE7 0%, #A29BFE 100%); color: white; border: none;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white mb-0">🎟️ Voucher Saya</h6>
                        </div>
                        <i class="fas fa-ticket-alt text-white" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
                <div class="card-body">
                    <h3 class="mb-2" style="color: #6C5CE7;">{{ $totalVouchers }}</h3>
                    <p class="text-muted small mb-3">
                        Aktif: <strong>{{ $activeVouchers }}</strong> | Terpakai: <strong>{{ $usedVouchers }}</strong>
                    </p>
                    <a href="{{ route('voucher.index') }}" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-ticket-alt me-2"></i> Kelola Voucher
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row">
        <!-- Recent Transactions -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background-color: #f8f9fa; border-bottom: 2px solid #FF6B6B;">
                    <h5 class="mb-0"><i class="fas fa-history text-danger"></i> Transaksi Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    @if($recentTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <tbody>
                                    @foreach($recentTransactions as $transaction)
                                        <tr>
                                            <td>
                                                <div>
                                                    <h6 class="mb-1">
                                                        <i class="fas fa-arrow-right text-{{ $transaction->type === 'topup' ? 'success' : 'danger' }}"></i>
                                                        {{ ucfirst($transaction->type) }}
                                                    </h6>
                                                    <small class="text-muted">{{ $transaction->created_at->format('d M Y, H:i') }}</small>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <h6 class="mb-1 text-{{ $transaction->type === 'topup' ? 'success' : 'danger' }}">
                                                    {{ $transaction->type === 'topup' ? '+' : '-' }}Rp {{ number_format($transaction->amount, 0, ',', '.') }}
                                                </h6>
                                                <small>
                                                    <span class="badge bg-{{ $transaction->status === 'completed' ? 'success' : ($transaction->status === 'pending' ? 'warning' : 'danger') }}">
                                                        {{ ucfirst($transaction->status) }}
                                                    </span>
                                                </small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 text-center border-top">
                            <a href="{{ route('wallet.history') }}" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-arrow-right me-1"></i> Lihat Semua
                            </a>
                        </div>
                    @else
                        <div class="p-5 text-center">
                            <i class="fas fa-inbox text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-3">Belum ada transaksi</p>
                            <a href="{{ route('wallet.topup') }}" class="btn btn-danger btn-sm">
                                <i class="fas fa-plus-circle me-1"></i> Top Up Sekarang
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Loyalty Transactions -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background-color: #f8f9fa; border-bottom: 2px solid #FFD93D;">
                    <h5 class="mb-0"><i class="fas fa-star text-warning"></i> Aktivitas Loyalty</h5>
                </div>
                <div class="card-body p-0">
                    @if($recentLoyaltyTransactions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <tbody>
                                    @foreach($recentLoyaltyTransactions as $transaction)
                                        <tr>
                                            <td>
                                                <div>
                                                    <h6 class="mb-1">
                                                        <i class="fas fa-{{ $transaction->type === 'earn' ? 'plus' : 'minus' }}-circle text-{{ $transaction->type === 'earn' ? 'success' : 'danger' }}"></i>
                                                        {{ $transaction->type === 'earn' ? 'Poin Diperoleh' : 'Poin Ditukar' }}
                                                    </h6>
                                                    <small class="text-muted">{{ $transaction->description ?? $transaction->created_at->format('d M Y') }}</small>
                                                </div>
                                            </td>
                                            <td class="text-end">
                                                <h6 class="mb-1 text-{{ $transaction->type === 'earn' ? 'success' : 'danger' }}">
                                                    {{ $transaction->type === 'earn' ? '+' : '-' }}{{ $transaction->points }}
                                                </h6>
                                                <small class="text-muted">{{ $transaction->created_at->format('d M Y') }}</small>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="p-3 text-center border-top">
                            <a href="{{ route('loyalty.index') }}" class="btn btn-sm btn-outline-warning">
                                <i class="fas fa-arrow-right me-1"></i> Lihat Detail
                            </a>
                        </div>
                    @else
                        <div class="p-5 text-center">
                            <i class="fas fa-gift text-muted" style="font-size: 3rem;"></i>
                            <p class="text-muted mt-3 mb-3">Belum ada aktivitas loyalty</p>
                            <a href="{{ route('wallet.topup') }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-plus-circle me-1"></i> Top Up untuk Dapatkan Poin
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Stats -->
    <div class="row mt-4 mb-4">
        <!-- Quick Actions Card -->
        <div class="col-lg-4 mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header" style="background-color: #f8f9fa;">
                    <h5 class="mb-0"><i class="fas fa-bolt"></i> Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('wallet.topup') }}" class="btn btn-danger">
                            <i class="fas fa-credit-card me-2"></i> Top Up Wallet
                        </a>
                        <a href="{{ route('promo.index') }}" class="btn btn-warning">
                            <i class="fas fa-gift me-2"></i> Lihat Promo
                        </a>
                        <a href="{{ route('voucher.index') }}" class="btn btn-primary">
                            <i class="fas fa-ticket-alt me-2"></i> Voucher Saya
                        </a>
                        <a href="{{ route('loyalty.index') }}" class="btn btn-success">
                            <i class="fas fa-star me-2"></i> Loyalty Points
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="col-lg-8">
            <div class="row">
                <!-- Total Top-ups -->
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="card-text text-muted small mb-2">Total Top-up</p>
                                    <h4 class="card-title mb-0 text-danger">{{ $totalTopupCount }}</h4>
                                </div>
                                <i class="fas fa-arrow-up-right fa-2x text-danger opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Promos -->
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="card-text text-muted small mb-2">Promo Aktif</p>
                                    <h4 class="card-title mb-0 text-warning">{{ $activePromos }}</h4>
                                </div>
                                <i class="fas fa-gift fa-2x text-warning opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Vouchers -->
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="card-text text-muted small mb-2">Voucher Aktif</p>
                                    <h4 class="card-title mb-0 text-info">{{ $activeVouchers }}</h4>
                                </div>
                                <i class="fas fa-check-circle fa-2x text-info opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Used Vouchers -->
                <div class="col-md-6 mb-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="card-text text-muted small mb-2">Voucher Terpakai</p>
                                    <h4 class="card-title mb-0 text-success">{{ $usedVouchers }}</h4>
                                </div>
                                <i class="fas fa-check-double fa-2x text-success opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    <!-- Info Banner -->
    <div class="row">
        <div class="col-12">
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fas fa-info-circle me-3 mt-1 flex-shrink-0"></i>
                    <div>
                        <h5 class="alert-heading mb-2">💡 Tips & Trik</h5>
                        <p class="mb-0">
                            Dapatkan voucher gratis dengan mengklaim promo di halaman 
                            <a href="{{ route('promo.index') }}" class="alert-link">Promo</a>. 
                            Gunakan voucher Anda untuk mendapatkan diskon saat melakukan top-up! 
                            Setiap top-up juga memberikan poin loyalty untuk naik tier.
                        </p>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    </div>
</div>

<style>
    .card:hover {
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12) !important;
        transition: all 0.3s ease;
    }
    
    .btn {
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
    }
</style>
@endsection
