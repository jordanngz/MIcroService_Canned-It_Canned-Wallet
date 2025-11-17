@extends('layouts.app')

@section('title', 'Top Up - Canned It')

@section('content')
<div class="container-xxl">
    <div class="row mb-4">
        <div class="col-lg-8">
            <h2 class="mb-2"><i class="fas fa-credit-card"></i> Top-Up Saldo E-Money</h2>
            <p class="text-muted">Tambahkan saldo digital wallet Anda dengan mudah</p>
        </div>
    </div>

    <!-- Balance Card -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card border-0 text-white" style="background: linear-gradient(135deg, #FF6B6B 0%, #FF8E8E 100%);">
                <div class="card-body">
                    <p class="mb-2 opacity-75"><i class="fas fa-wallet"></i> Saldo Anda Saat Ini</p>
                    <h2 class="mb-0">Rp {{ number_format($balance->balance, 0, ',', '.') }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Top-Up Form -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Top-Up Saldo</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('topup.store') }}" id="topupForm">
                        @csrf

                        <div class="mb-3">
                            <label for="amount" class="form-label">Nominal Top-Up</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount') }}" 
                                       step="1000" min="10000" max="10000000" placeholder="10000" required
                                       oninput="updateFinalAmount()">
                            </div>
                            @error('amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">
                                Minimum: Rp 10.000 | Maksimum: Rp 10.000.000
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="payment_method" class="form-label">Metode Pembayaran</label>
                            <select class="form-select form-select-lg @error('payment_method') is-invalid @enderror" 
                                    id="payment_method" name="payment_method" required>
                                <option value="">-- Pilih Metode Pembayaran --</option>
                                <option value="credit_card" {{ old('payment_method') === 'credit_card' ? 'selected' : '' }}>
                                    <i class="fas fa-credit-card"></i> Kartu Kredit
                                </option>
                                <option value="debit_card" {{ old('payment_method') === 'debit_card' ? 'selected' : '' }}>
                                    <i class="fas fa-credit-card"></i> Kartu Debit
                                </option>
                                <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>
                                    <i class="fas fa-building"></i> Transfer Bank
                                </option>
                                <option value="e_wallet" {{ old('payment_method') === 'e_wallet' ? 'selected' : '' }}>
                                    <i class="fas fa-mobile-alt"></i> E-Wallet
                                </option>
                            </select>
                            @error('payment_method')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($userVouchers->count() > 0)
                        <div class="mb-3">
                            <label for="voucher_id" class="form-label">Gunakan Voucher (Opsional)</label>
                            <select class="form-select form-select-lg" id="voucher_id" name="voucher_id"
                                    onchange="updateFinalAmount()">
                                <option value="">-- Tanpa Voucher --</option>
                                @foreach($userVouchers as $voucher)
                                <option value="{{ $voucher->id }}" 
                                        data-discount-type="{{ $voucher->promo->discount_type }}"
                                        data-discount-value="{{ $voucher->promo->discount_value }}">
                                    @if($voucher->promo->discount_type === 'fixed')
                                        {{ $voucher->promo->code }} (Diskon Rp {{ number_format($voucher->promo->discount_value, 0, ',', '.') }})
                                    @else
                                        {{ $voucher->promo->code }} (Diskon {{ number_format($voucher->promo->discount_value, 0) }}%)
                                    @endif
                                </option>
                                @endforeach
                            </select>
                            <small class="text-muted d-block mt-2">
                                Pilih voucher untuk mendapatkan diskon tambahan
                            </small>
                        </div>
                        @endif

                        <!-- Calculation Summary -->
                        <div class="mb-3">
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted d-block">Nominal</small>
                                    <p class="mb-0">Rp <span id="display-amount">0</span></p>
                                </div>
                                <div class="col-6" id="discount-section" style="display: none;">
                                    <small class="text-muted d-block">Diskon</small>
                                    <p class="mb-0 text-danger">- Rp <span id="display-discount">0</span></p>
                                </div>
                            </div>
                            <hr>
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted d-block">Total Pembayaran</small>
                                    <h5 class="mb-0">Rp <span id="display-final">0</span></h5>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Saldo Setelah Top-Up</small>
                                    <h5 class="mb-0 text-success">Rp <span id="display-new-balance">0</span></h5>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-check-circle"></i> Proses Top-Up
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Top-Up</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Saldo Aktif</small>
                        <h5 class="mb-0">Rp {{ number_format($balance->balance, 0, ',', '.') }}</h5>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Total Pengeluaran</small>
                        <h5 class="mb-0">Rp {{ number_format($balance->total_spent, 0, ',', '.') }}</h5>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Total Top-Up</small>
                        <h5 class="mb-0">Rp {{ number_format($balance->total_topup, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>

            @if($userVouchers->count() > 0)
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-ticket-alt"></i> Voucher Tersedia</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">Anda memiliki {{ $userVouchers->count() }} voucher aktif</p>
                    <a href="{{ route('voucher.index') }}" class="btn btn-sm btn-outline-primary w-100">
                        <i class="fas fa-list"></i> Lihat Semua Voucher
                    </a>
                </div>
            </div>
            @else
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-gift"></i> Dapatkan Voucher</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">Anda belum memiliki voucher. Ambil promo sekarang untuk mendapatkan diskon!</p>
                    <a href="{{ route('promo.index') }}" class="btn btn-sm btn-primary w-100">
                        <i class="fas fa-gift"></i> Lihat Promo
                    </a>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Transaction History -->
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-history"></i> Riwayat Top-Up</h5>
                </div>
                <div class="card-body">
                    @if($topups->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover table-borderless">
                                <thead class="table-light">
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>ID Transaksi</th>
                                        <th>Nominal</th>
                                        <th>Diskon</th>
                                        <th>Total</th>
                                        <th>Metode</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($topups as $topup)
                                    <tr>
                                        <td>{{ $topup->created_at->format('d M Y H:i') }}</td>
                                        <td><small class="text-muted">{{ $topup->transaction_id }}</small></td>
                                        <td>Rp {{ number_format($topup->amount, 0, ',', '.') }}</td>
                                        <td>
                                            @if($topup->amount != $topup->final_amount)
                                                <span class="text-danger">- Rp {{ number_format($topup->amount - $topup->final_amount, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td><strong>Rp {{ number_format($topup->final_amount, 0, ',', '.') }}</strong></td>
                                        <td><small>{{ ucfirst(str_replace('_', ' ', $topup->payment_method)) }}</small></td>
                                        <td>
                                            @if($topup->status === 'success')
                                                <span class="badge bg-success">Berhasil</span>
                                            @elseif($topup->status === 'pending')
                                                <span class="badge bg-warning">Pending</span>
                                            @else
                                                <span class="badge bg-danger">Gagal</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <nav aria-label="Page navigation">
                            {{ $topups->links('pagination::bootstrap-5') }}
                        </nav>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-inbox fa-4x text-muted mb-3 opacity-50"></i>
                            <h5 class="text-muted">Belum ada riwayat top-up</h5>
                            <p class="text-muted small">Mulai top-up saldo Anda sekarang!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
const currentBalance = {{ $balance->balance }};

function formatCurrency(value) {
    return value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function updateFinalAmount() {
    const amountInput = document.getElementById('amount');
    const voucherSelect = document.getElementById('voucher_id');
    const amount = parseFloat(amountInput.value) || 0;
    
    let finalAmount = amount;
    let discount = 0;

    if (voucherSelect.value) {
        const selectedOption = voucherSelect.options[voucherSelect.selectedIndex];
        const discountType = selectedOption.getAttribute('data-discount-type');
        const discountValue = parseFloat(selectedOption.getAttribute('data-discount-value')) || 0;

        if (discountType === 'fixed') {
            discount = discountValue;
        } else {
            discount = (amount * discountValue) / 100;
        }

        finalAmount = amount - discount;
        if (finalAmount < 0) finalAmount = 0;
    }

    const newBalance = currentBalance + finalAmount;

    // Update display
    document.getElementById('display-amount').textContent = formatCurrency(Math.round(amount));
    document.getElementById('display-final').textContent = formatCurrency(Math.round(finalAmount));
    document.getElementById('display-new-balance').textContent = formatCurrency(Math.round(newBalance));

    if (discount > 0) {
        document.getElementById('discount-section').style.display = 'block';
        document.getElementById('display-discount').textContent = formatCurrency(Math.round(discount));
    } else {
        document.getElementById('discount-section').style.display = 'none';
    }
}

// Initial calculation
document.getElementById('amount').addEventListener('input', updateFinalAmount);
if (document.getElementById('voucher_id')) {
    document.getElementById('voucher_id').addEventListener('change', updateFinalAmount);
}
updateFinalAmount();
</script>
@endsection

@endsection
