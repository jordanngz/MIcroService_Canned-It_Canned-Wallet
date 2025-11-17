@extends('layouts.app')

@section('title', 'Voucher Saya - Canned Wallet')

@section('content')
<div class="container-xxl">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h2 class="mb-2"><i class="fas fa-ticket-alt"></i> Voucher Saya</h2>
            <p class="text-muted">Kelola kode voucher diskon Anda dengan mudah</p>
        </div>
    </div>

    <!-- Voucher Stats -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 bg-success bg-opacity-10">
                <div class="card-body text-center">
                    <h3 class="text-success mb-2">{{ $activeVouchers->count() }}</h3>
                    <p class="text-muted mb-0"><i class="fas fa-check-circle"></i> Voucher Aktif</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 bg-primary bg-opacity-10">
                <div class="card-body text-center">
                    <h3 class="text-primary mb-2">{{ $usedVouchers->count() }}</h3>
                    <p class="text-muted mb-0"><i class="fas fa-check-double"></i> Sudah Digunakan</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 bg-danger bg-opacity-10">
                <div class="card-body text-center">
                    <h3 class="text-danger mb-2">{{ $expiredVouchers->count() }}</h3>
                    <p class="text-muted mb-0"><i class="fas fa-times-circle"></i> Kadaluarsa</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabs for Voucher Status -->
    <div class="card">
        <div class="card-header">
            <ul class="nav nav-tabs card-header-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="active-tab" data-bs-toggle="tab" data-bs-target="#active" 
                            type="button" role="tab" aria-controls="active" aria-selected="true">
                        <i class="fas fa-check-circle"></i> Aktif ({{ $activeVouchers->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="used-tab" data-bs-toggle="tab" data-bs-target="#used" 
                            type="button" role="tab" aria-controls="used" aria-selected="false">
                        <i class="fas fa-check-double"></i> Digunakan ({{ $usedVouchers->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="expired-tab" data-bs-toggle="tab" data-bs-target="#expired" 
                            type="button" role="tab" aria-controls="expired" aria-selected="false">
                        <i class="fas fa-times-circle"></i> Kadaluarsa ({{ $expiredVouchers->count() }})
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body">
            <div class="tab-content">
                <!-- Active Vouchers -->
                <div class="tab-pane fade show active" id="active" role="tabpanel">
                    @if($activeVouchers->count() > 0)
                        <div class="row g-4">
                            @foreach($activeVouchers as $voucher)
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border-2 border-success">
                                    <div class="card-header bg-success text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-star"></i>
                                            @if($voucher->promo->discount_type === 'fixed')
                                                Rp {{ number_format($voucher->promo->discount_value, 0, ',', '.') }}
                                            @else
                                                {{ number_format($voucher->promo->discount_value, 0) }}%
                                            @endif
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-title mb-2">{{ $voucher->promo->name }}</h6>
                                        <p class="card-text text-muted small mb-3">
                                            {{ $voucher->promo->description ?? 'Voucher diskon eksklusif' }}
                                        </p>

                                        <div class="mb-3 p-3 bg-light rounded">
                                            <small class="text-muted d-block mb-2">
                                                <i class="fas fa-barcode"></i> Kode Voucher:
                                            </small>
                                            <code class="d-block my-2" style="font-size: 1rem; font-weight: bold;">{{ $voucher->voucher_code }}</code>
                                            <button class="btn btn-sm btn-outline-secondary w-100" 
                                                    onclick="copyToClipboard('{{ $voucher->voucher_code }}', this)">
                                                <i class="fas fa-copy"></i> Salin Kode
                                            </button>
                                        </div>

                                        <small class="text-muted d-block mb-3">
                                            <i class="fas fa-calendar-check"></i> Berlaku hingga: 
                                            <strong>{{ $voucher->expired_at->format('d M Y') }}</strong>
                                        </small>

                                        <div class="d-flex gap-2">
                                            <a href="{{ route('wallet.topup', ['voucher_id' => $voucher->id]) }}" class="btn btn-sm btn-success flex-grow-1 text-center py-2">
                                                <i class="fas fa-ticket-alt"></i> Gunakan
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3 opacity-50"></i>
                            <h5 class="text-muted">Belum ada voucher aktif</h5>
                            <p class="text-muted small mb-3">Dapatkan voucher dengan mengambil promo yang tersedia</p>
                            <a href="{{ route('promo.index') }}" class="btn btn-danger">
                                <i class="fas fa-gift"></i> Lihat Promo Terbaru
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Used Vouchers -->
                <div class="tab-pane fade" id="used" role="tabpanel">
                    @if($usedVouchers->count() > 0)
                        <div class="row g-4">
                            @foreach($usedVouchers as $voucher)
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border-2 border-secondary opacity-75">
                                    <div class="card-header bg-secondary text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-check-double"></i>
                                            @if($voucher->promo->discount_type === 'fixed')
                                                Rp {{ number_format($voucher->promo->discount_value, 0, ',', '.') }}
                                            @else
                                                {{ number_format($voucher->promo->discount_value, 0) }}%
                                            @endif
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-title mb-2">{{ $voucher->promo->name }}</h6>
                                        <p class="card-text text-muted small mb-3">
                                            {{ $voucher->promo->description ?? 'Voucher diskon eksklusif' }}
                                        </p>

                                        <div class="mb-3 p-3 bg-light rounded">
                                            <small class="text-muted d-block mb-2">
                                                <i class="fas fa-barcode"></i> Kode Voucher:
                                            </small>
                                            <code class="d-block my-2" style="font-size: 1rem; font-weight: bold;">{{ $voucher->voucher_code }}</code>
                                        </div>

                                        <small class="text-muted d-block mb-3">
                                            <i class="fas fa-check-circle"></i> Digunakan pada: 
                                            <strong>{{ $voucher->used_at->format('d M Y H:i') }}</strong>
                                        </small>

                                        <span class="badge bg-secondary w-100 text-center py-2">
                                            <i class="fas fa-check-double"></i> Sudah Digunakan
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3 opacity-50"></i>
                            <h5 class="text-muted">Belum ada voucher yang digunakan</h5>
                            <p class="text-muted small">Gunakan voucher Anda di halaman top-up</p>
                        </div>
                    @endif
                </div>

                <!-- Expired Vouchers -->
                <div class="tab-pane fade" id="expired" role="tabpanel">
                    @if($expiredVouchers->count() > 0)
                        <div class="row g-4">
                            @foreach($expiredVouchers as $voucher)
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 border-2 border-danger opacity-75">
                                    <div class="card-header bg-danger text-white">
                                        <h6 class="mb-0">
                                            <i class="fas fa-times-circle"></i>
                                            @if($voucher->promo->discount_type === 'fixed')
                                                Rp {{ number_format($voucher->promo->discount_value, 0, ',', '.') }}
                                            @else
                                                {{ number_format($voucher->promo->discount_value, 0) }}%
                                            @endif
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <h6 class="card-title mb-2">{{ $voucher->promo->name }}</h6>
                                        <p class="card-text text-muted small mb-3">
                                            {{ $voucher->promo->description ?? 'Voucher diskon eksklusif' }}
                                        </p>

                                        <div class="mb-3 p-3 bg-light rounded">
                                            <small class="text-muted d-block mb-2">
                                                <i class="fas fa-barcode"></i> Kode Voucher:
                                            </small>
                                            <code class="d-block my-2" style="font-size: 1rem; font-weight: bold;">{{ $voucher->voucher_code }}</code>
                                        </div>

                                        <small class="text-muted d-block mb-3">
                                            <i class="fas fa-times-circle"></i> Berakhir pada: 
                                            <strong>{{ $voucher->expired_at->format('d M Y') }}</strong>
                                        </small>

                                        <span class="badge bg-danger w-100 text-center py-2">
                                            <i class="fas fa-times-circle"></i> Kadaluarsa
                                        </span>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3 opacity-50"></i>
                            <h5 class="text-muted">Belum ada voucher yang kadaluarsa</h5>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
function copyToClipboard(text, button) {
    navigator.clipboard.writeText(text).then(() => {
        // Save original button text and icon
        const originalHTML = button.innerHTML;
        
        // Change button to show success state
        button.innerHTML = '<i class="fas fa-check"></i> Berhasil Disalin!';
        button.classList.add('btn-success');
        button.classList.remove('btn-outline-secondary');
        
        // Reset after 2 seconds
        setTimeout(() => {
            button.innerHTML = originalHTML;
            button.classList.remove('btn-success');
            button.classList.add('btn-outline-secondary');
        }, 2000);

        // Show toast notification
        showToast('Kode voucher berhasil disalin ke clipboard!', 'success');
    }).catch(err => {
        showToast('Gagal menyalin kode voucher', 'error');
    });
}

function showToast(message, type = 'info') {
    const bgClass = {
        'success': 'bg-success',
        'error': 'bg-danger',
        'info': 'bg-info',
        'warning': 'bg-warning'
    }[type] || 'bg-info';

    const alert = document.createElement('div');
    alert.className = `alert ${bgClass} text-white position-fixed bottom-0 end-0 m-3 shadow`;
    alert.style.zIndex = '9999';
    alert.style.maxWidth = '300px';
    alert.innerHTML = `
        <div class="d-flex align-items-center">
            <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'times-circle' : 'info-circle'} me-2"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(alert);
    
    setTimeout(() => {
        alert.remove();
    }, 3000);
}
</script>
@endsection

@endsection
