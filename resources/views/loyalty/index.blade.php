@extends('layouts.app')

@section('title', 'Loyalty Points - Canned Wallet')

@section('content')
<div class="container-xxl">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-3">
                <i class="fas fa-star text-warning"></i> Program Loyalitas
            </h1>
        </div>
    </div>

    <!-- Loyalty Points Overview -->
    <div class="row mb-4">
        <div class="col-lg-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header" style="background: linear-gradient(135deg, #FFD93D 0%, #FFE082 100%); color: white; border: none;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white mb-0">Total Poin Loyalty</h6>
                        </div>
                        <i class="fas fa-star text-white" style="font-size: 2rem;"></i>
                    </div>
                </div>
                <div class="card-body">
                    <h2 class="mb-3" style="color: #FFD93D;">{{ $loyaltyPoints->total_points }}</h2>
                    <div class="progress mb-3" style="height: 8px;">
                        @php
                            $tierPoints = [
                                'Bronze' => 5000,
                                'Silver' => 10000,
                                'Gold' => 25000,
                                'Platinum' => 50000,
                                'Diamond' => 50000,
                            ];
                            $maxPoints = 50000;
                            $progress = min(($loyaltyPoints->earned_points / $maxPoints) * 100, 100);
                        @endphp
                        <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%; background: linear-gradient(90deg, #FFD93D 0%, #FFC107 100%);" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-header" style="background-color: #f8f9fa; border-bottom: 2px solid #FFC107;">
                    <h6 class="mb-0"><i class="fas fa-crown me-2"></i>Status Tier Anda</h6>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h3 style="color: #FFD93D;" class="mb-2">{{ $loyaltyPoints->getTierName() }}</h3>
                        <p class="text-muted small">Poin Earned: {{ $loyaltyPoints->earned_points }}</p>
                    </div>

                    @php $benefits = $loyaltyPoints->getTierBenefits(); @endphp
                    <div class="row text-center">
                        <div class="col-6 mb-2">
                            <small class="text-muted d-block">Cashback</small>
                            <h6 class="text-success">{{ $benefits['cashback'] }}%</h6>
                        </div>
                        <div class="col-6 mb-2">
                            <small class="text-muted d-block">Diskon</small>
                            <h6 class="text-info">{{ $benefits['discount'] }}%</h6>
                        </div>
                    </div>
                    @if($benefits['priority_support'])
                        <div class="mt-3 text-center">
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle me-1"></i> Priority Support
                            </span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Tier Roadmap -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header" style="background-color: #f8f9fa;">
            <h6 class="mb-0"><i class="fas fa-trophy me-2"></i>Tier Progression</h6>
        </div>
        <div class="card-body">
            <div class="row">
                @foreach(['Bronze', 'Silver', 'Gold', 'Platinum', 'Diamond'] as $tier)
                    @php
                        $tierPoints = ['Bronze' => 0, 'Silver' => 5000, 'Gold' => 10000, 'Platinum' => 25000, 'Diamond' => 50000];
                        $isCurrentTier = $loyaltyPoints->getTierName() === $tier;
                        $tierColor = match($tier) {
                            'Bronze' => '#CD7F32',
                            'Silver' => '#C0C0C0',
                            'Gold' => '#FFD700',
                            'Platinum' => '#E5E4E2',
                            'Diamond' => '#B9F2FF',
                            default => '#ccc'
                        };
                    @endphp
                    <div class="col-md-2-4 text-center mb-3">
                        <div class="p-3 border rounded {{ $isCurrentTier ? 'bg-light border-warning border-2' : '' }}">
                            <div style="font-size: 2rem; color: {{ $tierColor }}; margin-bottom: 10px;">
                                <i class="fas fa-star"></i>
                            </div>
                            <h6 class="mb-2">{{ $tier }}</h6>
                            <small class="text-muted d-block">{{ $tierPoints[$tier] }}+ Points</small>
                            @if($isCurrentTier)
                                <span class="badge bg-warning text-dark mt-2">Current</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Loyalty Transactions -->
    <div class="card border-0 shadow-sm">
        <div class="card-header" style="background-color: #f8f9fa; border-bottom: 2px solid #FFD93D;">
            <h6 class="mb-0"><i class="fas fa-history me-2"></i>Riwayat Aktivitas Loyalty</h6>
        </div>
        <div class="card-body p-0">
            @if($transactions->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th>Deskripsi</th>
                                <th>Poin</th>
                                <th>Saldo Sebelum</th>
                                <th>Saldo Sesudah</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr class="align-middle">
                                    <td>
                                        <small>{{ $transaction->created_at->format('d M Y, H:i') }}</small>
                                    </td>
                                    <td>
                                        @if($transaction->type === 'earn')
                                            <span class="badge bg-success">Kumpul Poin</span>
                                        @else
                                            <span class="badge bg-danger">Tukar Poin</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $transaction->description }}</small>
                                    </td>
                                    <td>
                                        <h6 class="mb-0 {{ $transaction->type === 'earn' ? 'text-success' : 'text-danger' }}">
                                            {{ $transaction->type === 'earn' ? '+' : '-' }}{{ $transaction->points }}
                                        </h6>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $transaction->balance_before }}</small>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $transaction->balance_after }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4 d-flex justify-content-between align-items-center border-top">
                    <div class="text-muted small">
                        Menampilkan {{ $transactions->firstItem() }} - {{ $transactions->lastItem() }} dari {{ $transactions->total() }} aktivitas
                    </div>
                    <nav>
                        {{ $transactions->links('pagination::bootstrap-4') }}
                    </nav>
                </div>
            @else
                <div class="p-5 text-center">
                    <i class="fas fa-star text-muted" style="font-size: 4rem;"></i>
                    <p class="text-muted mt-3 mb-4">Belum ada aktivitas loyalty</p>
                    <a href="{{ route('wallet.topup') }}" class="btn btn-warning">
                        <i class="fas fa-plus-circle me-2"></i> Top Up untuk Dapatkan Poin
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Info Card -->
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3"><i class="fas fa-info-circle text-info me-2"></i>Cara Kerja Program Loyalitas</h6>
            <ul class="small">
                <li><strong>Kumpul Poin:</strong> Dapatkan 1 poin untuk setiap Rp 1.000 top-up wallet Anda</li>
                <li><strong>Tier Benefits:</strong> Poin yang terkumpul menentukan tier membership Anda</li>
                <li><strong>Rewards:</strong> Tukarkan poin Anda dengan berbagai reward menarik</li>
                <li><strong>Cashback & Diskon:</strong> Dapatkan cashback dan diskon berdasarkan tier Anda</li>
                <li><strong>Priority Support:</strong> Member tier Platinum & Diamond mendapat dukungan prioritas</li>
            </ul>
        </div>
    </div>

    <div class="mt-4 text-center">
        <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

<style>
    .col-md-2-4 {
        flex: 0 0 20%;
        max-width: 20%;
    }
    
    @media (max-width: 992px) {
        .col-md-2-4 {
            flex: 0 0 25%;
            max-width: 25%;
        }
    }
    
    @media (max-width: 768px) {
        .col-md-2-4 {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }
</style>
@endsection
