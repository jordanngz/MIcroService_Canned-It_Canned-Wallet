@extends('layouts.app')

@section('title', 'Top Up - Canned Wallet')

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
                    <h2 class="mb-0">{{ $wallet->formatted_balance }}</h2>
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
                    <form method="POST" action="{{ route('wallet.topup.store') }}" id="topupForm">
                        @csrf

                        <!-- Preset Amounts -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Pilih Nominal</label>
                            <div class="row g-2" id="presetAmounts">
                                <div class="col-6 col-md-4">
                                    <button type="button" class="btn btn-outline-danger w-100 preset-amount" data-amount="50000">
                                        <small>Rp 50.000</small>
                                    </button>
                                </div>
                                <div class="col-6 col-md-4">
                                    <button type="button" class="btn btn-outline-danger w-100 preset-amount" data-amount="100000">
                                        <small>Rp 100.000</small>
                                    </button>
                                </div>
                                <div class="col-6 col-md-4">
                                    <button type="button" class="btn btn-outline-danger w-100 preset-amount" data-amount="250000">
                                        <small>Rp 250.000</small>
                                    </button>
                                </div>
                                <div class="col-6 col-md-4">
                                    <button type="button" class="btn btn-outline-danger w-100 preset-amount" data-amount="500000">
                                        <small>Rp 500.000</small>
                                    </button>
                                </div>
                                <div class="col-6 col-md-4">
                                    <button type="button" class="btn btn-outline-danger w-100 preset-amount" data-amount="1000000">
                                        <small>Rp 1.000.000</small>
                                    </button>
                                </div>
                                <div class="col-6 col-md-4">
                                    <button type="button" class="btn btn-outline-danger w-100 preset-amount" data-amount="2000000">
                                        <small>Rp 2.000.000</small>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Custom Amount -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Atau Masukkan Nominal Custom</label>
                            <div class="input-group input-group-lg">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control @error('custom_amount') is-invalid @enderror" 
                                       id="customAmount" name="custom_amount" placeholder="Masukkan nominal" 
                                       min="10000" step="1000" max="50000000">
                            </div>
                            @error('custom_amount')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">
                                Minimum: Rp 10.000 | Maksimum: Rp 50.000.000
                            </small>
                        </div>

                        <input type="hidden" id="selectedAmount" name="amount" value="">
                        <input type="hidden" id="applied_voucher_id" name="voucher_id" value="">
                        <input type="hidden" id="applied_promo_id" name="promo_id" value="">

                        <!-- Voucher Selection -->
                        @if($userVouchers->count() > 0)
                        <div class="mb-4">
                            <label for="voucher_id" class="form-label fw-bold">Gunakan Voucher (Opsional)</label>
                            <select class="form-select form-select-lg @error('voucher_id') is-invalid @enderror" 
                                    id="voucher_id" name="voucher_id" onchange="updateCalculation()">
                                <option value="">-- Tanpa Voucher --</option>
                                @foreach($userVouchers as $voucher)
                                <option value="{{ $voucher->id }}" 
                                        data-discount-type="{{ $voucher->promo->discount_type }}"
                                        data-discount-value="{{ $voucher->promo->discount_value }}"
                                        data-voucher-code="{{ $voucher->voucher_code }}">
                                    @if($voucher->promo->discount_type === 'fixed')
                                        {{ $voucher->voucher_code }} - Rp {{ number_format($voucher->promo->discount_value, 0, ',', '.') }} ({{ $voucher->promo->name }})
                                    @else
                                        {{ $voucher->voucher_code }} - {{ number_format($voucher->promo->discount_value, 0) }}% ({{ $voucher->promo->name }})
                                    @endif
                                </option>
                                @endforeach
                            </select>
                            @error('voucher_id')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">
                                Pilih voucher untuk mendapatkan diskon tambahan
                            </small>
                        </div>
                        @endif

                        <!-- Promo / Voucher Code Input -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">Masukkan Kode Promo / Voucher (Opsional)</label>
                            <div class="input-group">
                                <input type="text" id="promoCodeInput" class="form-control" placeholder="Masukkan kode promo atau voucher">
                                <button type="button" id="validatePromoBtn" class="btn btn-outline-secondary">Validasi</button>
                            </div>
                            <div id="promoValidationMessage" class="small text-muted mt-2"></div>
                        </div>

                        <!-- Calculation Summary -->
                        <div class="mb-4 p-3 bg-light rounded">
                            <div class="row mb-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Nominal Top-Up</small>
                                    <p class="mb-0">Rp <span id="display-amount">0</span></p>
                                </div>
                                <div class="col-6" id="discount-section" style="display: none;">
                                    <small class="text-muted d-block">Diskon Voucher</small>
                                    <p class="mb-0 text-danger">- Rp <span id="display-discount">0</span></p>
                                </div>
                            </div>
                            <hr class="my-2">
                            <div class="row">
                                <div class="col-6">
                                    <small class="text-muted d-block">Total Pembayaran</small>
                                    <h5 class="mb-0">Rp <span id="display-final">0</span></h5>
                                </div>
                                <div class="col-6 text-end">
                                    <small class="text-muted d-block">Saldo Setelah Top-Up</small>
                                    <h5 class="mb-0 text-success">Rp <span id="display-new-balance">0</span></h5>
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 btn-lg py-3">
                            <i class="fas fa-credit-card me-2"></i> Lanjut ke Pembayaran
                        </button>

                        <div class="mt-3 text-center">
                            <a href="{{ route('dashboard') }}" class="text-muted text-decoration-none">Kembali ke Dashboard</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Section -->
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-info-circle"></i> Informasi Saldo</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Saldo Aktif</small>
                        <h5 class="mb-0">{{ $wallet->formatted_balance }}</h5>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Total Top-Up</small>
                        <h5 class="mb-0">Rp {{ number_format($wallet->total_topup, 0, ',', '.') }}</h5>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Total Pengeluaran</small>
                        <h5 class="mb-0">Rp {{ number_format($wallet->total_spent, 0, ',', '.') }}</h5>
                    </div>
                </div>
            </div>

            @if($userVouchers->count() > 0)
            <div class="card mb-3">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-ticket-alt"></i> Voucher Aktif</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-3">Anda memiliki <strong>{{ $userVouchers->count() }}</strong> voucher aktif</p>
                    <a href="{{ route('voucher.index') }}" class="btn btn-sm btn-outline-danger w-100">
                        <i class="fas fa-list"></i> Lihat Semua Voucher
                    </a>
                </div>
            </div>
            @endif

            <!-- Tips Card -->
            <div class="card border-0 bg-warning bg-opacity-10">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="fas fa-lightbulb text-warning me-2"></i>Tips</h6>
                    <ul class="small mb-0">
                        <li>Top-up minimum Rp 10.000</li>
                        <li>Dapatkan poin loyalitas untuk setiap top-up (1 poin per Rp 1.000)</li>
                        <li>Gunakan voucher untuk hemat lebih banyak</li>
                        <li>Pembayaran aman melalui Xendit</li>
                        <li>Proses instan setelah pembayaran dikonfirmasi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
const currentBalance = {{ $wallet->balance }};

// Loyalty tier benefits (provided by server)
const loyaltyDiscountPercent = {{ $tierBenefits['discount'] ?? 0 }};
const loyaltyCashbackPercent = {{ $tierBenefits['cashback'] ?? 0 }};

function formatCurrency(value) {
    return Math.round(value).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function updateCalculation() {
    const amountInput = document.getElementById('selectedAmount').value || 
                       document.getElementById('customAmount').value || 0;
    const voucherSelect = document.getElementById('voucher_id');
    const amount = parseFloat(amountInput) || 0;
    
    let finalAmount = amount;
    let discount = 0;
    let cashback = 0;
    let loyaltyDiscountAmount = 0;
    let loyaltyCashbackAmount = 0;

    // If a promo code validated (promo_id present), prefer that
    const appliedPromoId = document.getElementById('applied_promo_id').value || null;
    const appliedVoucherId = document.getElementById('applied_voucher_id').value || null;

    if (appliedPromoId) {
        // server-side returned discount amounts stored on the promo validation step via attributes
        const storedDiscount = parseFloat(document.getElementById('promoValidationMessage')?.dataset.discountAmount) || 0;
        const storedType = document.getElementById('promoValidationMessage')?.dataset.discountType || '';
        const storedValue = parseFloat(document.getElementById('promoValidationMessage')?.dataset.discountValue) || 0;

        discount = storedDiscount;
        finalAmount = amount - discount;
        if (storedType === 'cashback') {
            cashback = (amount * storedValue) / 100;
        }

    } else if (voucherSelect && voucherSelect.value) {
        const selectedOption = voucherSelect.options[voucherSelect.selectedIndex];
        const discountType = selectedOption.getAttribute('data-discount-type');
        const discountValue = parseFloat(selectedOption.getAttribute('data-discount-value')) || 0;

        if (discountType === 'fixed') {
            discount = Math.min(discountValue, amount);
        } else {
            discount = (amount * discountValue) / 100;
        }

        finalAmount = amount - discount;
        if (finalAmount < 0) finalAmount = 0;
    }

    // Update UI for cashback if any
    if (cashback > 0) {
        // show as small note under final price
        document.getElementById('promoValidationMessage').innerHTML = `Perkiraan cashback: Rp ${formatCurrency(cashback)}`;
    }

    // Apply loyalty discount (percentage) on top of any promo/voucher discount
    if (loyaltyDiscountPercent > 0) {
        loyaltyDiscountAmount = Math.round((finalAmount * loyaltyDiscountPercent) / 100);
        finalAmount = Math.max(0, finalAmount - loyaltyDiscountAmount);
    }

    // Loyalty cashback (display estimated cashback)
    if (loyaltyCashbackPercent > 0) {
        loyaltyCashbackAmount = Math.round((finalAmount * loyaltyCashbackPercent) / 100);
    }

    const newBalance = currentBalance + finalAmount;

    // Update display
    document.getElementById('display-amount').textContent = formatCurrency(amount);
    document.getElementById('display-final').textContent = formatCurrency(finalAmount);
    document.getElementById('display-new-balance').textContent = formatCurrency(newBalance);

    if (discount > 0) {
        document.getElementById('discount-section').style.display = 'block';
        document.getElementById('display-discount').textContent = formatCurrency(discount);
    } else {
        document.getElementById('discount-section').style.display = 'none';
    }

    // Show loyalty discount + cashback in promoValidationMessage area (append)
    const promoEl = document.getElementById('promoValidationMessage');
    let extra = '';
    if (loyaltyDiscountAmount > 0) {
        extra += ` | Loyalty diskon: Rp ${formatCurrency(loyaltyDiscountAmount)}`;
    }
    if (loyaltyCashbackAmount > 0) {
        extra += ` | Loyalty cashback (perkiraan): Rp ${formatCurrency(loyaltyCashbackAmount)}`;
    }
    if (extra) {
        promoEl.innerHTML = (promoEl.innerHTML || '') + extra;
    }
}

document.addEventListener('DOMContentLoaded', function() {
    // If page is opened with a voucher_id param, preapply it
    @if(request()->has('voucher_id'))
        const initialVoucherId = '{{ request()->get('voucher_id') }}';
        document.getElementById('applied_voucher_id').value = initialVoucherId;
        const vs = document.getElementById('voucher_id');
        if (vs) {
            vs.value = initialVoucherId;
        }
    @endif
    const customAmount = document.getElementById('customAmount');
    const selectedAmount = document.getElementById('selectedAmount');
    const presetButtons = document.querySelectorAll('.preset-amount');
    const form = document.getElementById('topupForm');

    // Preset amount click
    presetButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const amount = this.dataset.amount;
            selectedAmount.value = amount;
            customAmount.value = '';
            
            // Update button states
            presetButtons.forEach(btn => {
                btn.classList.remove('btn-danger');
                btn.classList.add('btn-outline-danger');
            });
            this.classList.add('btn-danger');
            this.classList.remove('btn-outline-danger');
            
            updateCalculation();
        });
    });

    // Custom amount input
    customAmount.addEventListener('input', function() {
        selectedAmount.value = this.value;
        presetButtons.forEach(btn => {
            btn.classList.remove('btn-danger');
            btn.classList.add('btn-outline-danger');
        });
        updateCalculation();
    });

    // Voucher change
    const voucherSelect = document.getElementById('voucher_id');
    if (voucherSelect) {
        voucherSelect.addEventListener('change', updateCalculation);
    }

    // Promo code validation
    const validatePromoBtn = document.getElementById('validatePromoBtn');
    const promoCodeInput = document.getElementById('promoCodeInput');
    if (validatePromoBtn) {
        validatePromoBtn.addEventListener('click', function() {
            const code = promoCodeInput.value.trim();
            const amountNow = parseFloat(document.getElementById('selectedAmount').value || document.getElementById('customAmount').value) || 0;
            if (!code) {
                document.getElementById('promoValidationMessage').textContent = 'Masukkan kode promo terlebih dahulu.';
                return;
            }
            if (!amountNow || amountNow < 10000) {
                document.getElementById('promoValidationMessage').textContent = 'Masukkan nominal top-up minimal Rp 10.000 untuk validasi kode.';
                return;
            }

            // POST to validate endpoint
            fetch('{{ route('voucher.validate') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ voucher_code: code, amount: amountNow })
            })
            .then(r => r.json())
            .then(data => {
                if (data.valid) {
                    // Set hidden inputs
                    if (data.voucher_id) {
                        document.getElementById('applied_voucher_id').value = data.voucher_id;
                        document.getElementById('applied_promo_id').value = '';
                        // Also clear select to avoid conflicts
                        if (voucherSelect) voucherSelect.value = data.voucher_id;
                    } else {
                        document.getElementById('applied_voucher_id').value = '';
                        document.getElementById('applied_promo_id').value = data.promo_id;
                        if (voucherSelect) voucherSelect.value = '';
                    }

                    // Store info for calculation in promoValidationMessage dataset
                    const el = document.getElementById('promoValidationMessage');
                    el.dataset.discountAmount = data.discount_amount || 0;
                    el.dataset.discountType = data.discount_type || '';
                    el.dataset.discountValue = data.discount_value || 0;

                    document.getElementById('promoValidationMessage').textContent = `Kode valid. Diskon: Rp ${formatCurrency(data.discount_amount || 0)}. Harga akhir: Rp ${formatCurrency(data.final_amount || 0)}.`;
                    updateCalculation();
                } else {
                    document.getElementById('promoValidationMessage').textContent = data.message || 'Kode tidak valid';
                }
            })
            .catch(err => {
                console.error(err);
                document.getElementById('promoValidationMessage').textContent = 'Gagal memvalidasi kode. Coba lagi.';
            });
        });
    }

    // Form submission
    form.addEventListener('submit', function(e) {
        let amount = parseInt(selectedAmount.value) || parseInt(customAmount.value);
        
        if (!amount || amount < 10000 || amount > 50000000) {
            e.preventDefault();
            alert('Silakan masukkan nominal yang valid (Rp 10.000 - Rp 50.000.000)');
            return false;
        }
    });

    // Initial calculation
    updateCalculation();
});
</script>
@endsection

@endsection
