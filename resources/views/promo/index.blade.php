@extends('layouts.app')

@section('title', 'Promo & Promosi - Canned Wallet')

@section('content')
<!-- Scoped styles for promo page (keeps view tidy and pretty) -->
<style>
    .promo-card { transition: transform .18s ease, box-shadow .18s ease; border-radius: 12px; overflow: hidden; }
    .promo-card:hover { transform: translateY(-6px); box-shadow: 0 12px 30px rgba(0,0,0,.10); }
    .promo-card .card-header { min-height: 130px; display:flex; align-items:center; justify-content:center; border-bottom: none; }
    .promo-card .card-header h4 { font-size: 1.4rem; margin-bottom: .25rem; }
    .promo-card .card-body { padding: 1.25rem; display:flex; flex-direction:column; }
    .grow { flex: 1 1 auto; }
    .promo-details { background: #f7fafc; border-radius: 8px; }
    .promo-status .badge { border-radius: 0.6rem; margin-right: .5rem; }
    .promo-status small { display:block; }
    .promo-actions { margin-top: .75rem; min-height: 58px; display:flex; align-items:center; }
    .promo-actions .btn { font-weight: 600; padding: .65rem .9rem; height:46px; }
    #currentPointsDisplay { font-size: 1.05rem; }
    @media (max-width: 767px) { .promo-card .card-header { min-height: 90px; } }
</style>

<!-- increased container padding and improved overall spacing -->
<div class="container-xxl py-5 px-4">
    <!-- increased margin and padding for header section -->
    <div class="row mb-5 pb-3">
        <div class="col-lg-8">
            <h2 class="mb-3"><i class="fas fa-gift"></i> Promo & Promosi</h2>
            <p class="text-muted mb-0">Ambil kesempatan untuk mendapatkan voucher diskon eksklusif</p>
        </div>
        <div class="col-lg-4 text-end align-self-center">
            <div class="small text-muted mb-2">Poin Anda</div>
            <div id="currentPointsDisplay" class="fw-bold fs-5">{{ number_format($currentPoints ?? 0,0,',','.') }} poin</div>
        </div>
    </div>

    <!-- improved search form spacing -->
    <div class="row mb-5">
        <div class="col-lg-4 ms-auto">
            <form action="{{ route('promo.search') }}" method="GET" class="input-group">
                <input type="text" class="form-control" name="q" placeholder="Cari promo...">
                <button class="btn btn-outline-danger" type="submit">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- increased padding and margin for info alert -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="alert alert-info p-4" role="alert">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Cara Menggunakan Promo:</strong> 
                Klik tombol "Ambil Voucher" untuk mendapatkan kode diskon unik. 
                Gunakan kode saat melakukan top-up untuk mendapatkan diskon!
            </div>
        </div>
    </div>

    <!-- Promo Grid -->
    @php
        $claimedPromoIds = [];
        if (isset($userVouchers) && is_iterable($userVouchers)) {
            $claimedPromoIds = collect($userVouchers)->map(function($v) {
                if (is_numeric($v)) return (int) $v;
                if (is_object($v)) return $v->promo_id ?? $v->id ?? null;
                if (is_array($v)) return $v['promo_id'] ?? $v['id'] ?? null;
                return $v;
            })->filter()->map(function($x){ return (int) $x; })->toArray();
        }
    @endphp

    @if($promos->count() > 0)
    <!-- increased gap from g-4 to g-5 for better spacing between cards -->
    <div class="row g-5 mb-5">
        @foreach($promos as $promo)
        <div class="col-md-6 col-lg-4">
              <div class="card promo-card h-100 border-0 shadow-sm hover-shadow transition-all">
                
                <!-- improved header padding -->
                <div class="card-header text-white p-5"
                     style="background: linear-gradient(135deg, @if($promo->discount_type === 'fixed') #FF6B6B @else #4ECDC4 @endif 0%, @if($promo->discount_type === 'fixed') #FF8E8E @else #7BE5DB @endif 100%);">
                    <div class="text-center">
                        <h4 class="mb-3">
                            @if($promo->discount_type === 'fixed')
                                Rp {{ number_format($promo->discount_value, 0, ',', '.') }}
                            @else
                                {{ number_format($promo->discount_value, 0) }}%
                            @endif
                        </h4>
                        <small>Diskon</small>
                        @php
                            $reqPoints = $promo->required_points ?? 0;
                            $hasReq = !empty($reqPoints) && $reqPoints > 0;
                            $endDateText = $promo->end_date ? $promo->end_date->format('d M Y') : null;
                            $daysLeft = $promo->end_date ? now()->diffInDays($promo->end_date, false) : null;
                            $isClaimed = in_array($promo->id, $claimedPromoIds ?? []);
                        @endphp

                        @if($hasReq)
                            <div class="mt-3">
                                @php $equivRp = $reqPoints * 100; @endphp
                                <span class="badge bg-warning text-dark">Butuh {{ number_format($reqPoints,0,',','.') }} poin</span>
                                <small class="text-muted ms-2">(setara Rp {{ number_format($equivRp,0,',','.') }})</small>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- increased card-body padding from default to p-4 -->
                <div class="card-body d-flex flex-column p-4">
                    <!-- improved title spacing -->
                    <h6 class="card-title fw-bold mb-3">{{ $promo->name }}</h6>

                    <!-- improved description spacing -->
                    <p class="card-text text-muted small mb-4">
                        {{ $promo->description ?? 'Promo spesial untuk Anda' }}
                    </p>

                    <!-- improved details box padding and spacing -->
                    <div class="mb-4 p-4 bg-light rounded small">
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Tipe Diskon:</span>
                            <strong>
                                @if($promo->discount_type === 'fixed')
                                    <span class="badge bg-danger">Nominal Tetap</span>
                                @else
                                    <span class="badge bg-info">Persentase</span>
                                @endif
                            </strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3 align-items-start gap-4">
                            <span class="text-muted">Status:</span>
                            <div>
                                @php
                                    $end = $promo->end_date ? $promo->end_date->format('d M Y') : null;
                                    $days = $promo->end_date ? now()->diffInDays($promo->end_date, false) : null;
                                @endphp
                                <strong class="d-flex align-items-center gap-2 promo-status">
                                    @if($promo->isValid())
                                        <span class="badge bg-success"><i class="fas fa-check-circle"></i> Aktif</span>
                                        @if($isClaimed)
                                            <span class="badge bg-secondary ms-2"><i class="fas fa-check"></i> Sudah Diklaim</span>
                                        @endif
                                    @else
                                        <span class="badge bg-danger"><i class="fas fa-times-circle"></i> Tidak Aktif</span>
                                    @endif
                                </strong>

                                @if($end)
                                    <div class="small text-muted mt-2">hingga {{ $end }}@if($days !== null && $days >= 0) ({{ $days }} hari lagi)@endif</div>
                                @endif
                            </div>
                        </div>
                        @if($promo->max_usage > 0)
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Kuota:</span>
                            @php
                                $remaining = max(0, $promo->max_usage - $promo->usage_count);
                                $percent = ($promo->max_usage > 0) ? round(($remaining / $promo->max_usage) * 100) : 0;
                            @endphp
                            <strong>
                                {{ $remaining }}/{{ $promo->max_usage }} <small class="text-muted">({{ $percent }}% tersisa)</small>
                            </strong>
                        </div>
                        @endif
                        @if(!empty($promo->required_points) && $promo->required_points > 0)
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Harga Poin:</span>
                            @php $rpEquivalent = $promo->required_points * 100; @endphp
                            <strong>{{ number_format($promo->required_points, 0, ',', '.') }} poin <small class="text-muted">(setara Rp {{ number_format($rpEquivalent,0,',','.') }})</small></strong>
                        </div>
                        @endif
                    </div>

                    <!-- improved date spacing -->
                    <small class="text-muted d-block mb-4">
                        <i class="fas fa-calendar-alt"></i>
                        {{ $promo->start_date->format('d M Y') }} - {{ $promo->end_date->format('d M Y') }}
                    </small>

                    <!-- Spacer to push button down -->
                    <div class="grow"></div>

                    <!-- improved button spacing with mt-4 -->
                    <div class="mt-4 promo-actions">
                            @php
                            // Prefer explicit required_points (only if > 0), fallback to alternative_points (only if > 0).
                            // If neither is set or both are zero, fall back to 1000 points so claims always go through
                            // the points-redemption flow and trigger point deduction on the server.
                            if (!empty($promo->required_points) && $promo->required_points > 0) {
                                $requiredPoints = (int) $promo->required_points;
                            } elseif (!empty($promo->alternative_points) && $promo->alternative_points > 0) {
                                $requiredPoints = (int) $promo->alternative_points;
                            } else {
                                $requiredPoints = 1000;
                            }
                            $isClaimed = in_array($promo->id, $claimedPromoIds ?? []);
                            $currentPts = $currentPoints ?? 0;

                            $btnDisabled = ($requiredPoints > 0 && $currentPts < $requiredPoints) ? 'disabled' : '';
                            $btnTitle = ($btnDisabled) ? 'Poin tidak cukup' : '';
                            $btnClass = ($btnDisabled) ? 'btn btn-secondary w-100' : 'btn btn-warning w-100 claim-promo-points-btn';
                        @endphp

                        @if($isClaimed)
                            <button class="btn btn-secondary w-100" disabled>
                                <i class="fas fa-check-circle"></i> Sudah Diklaim
                            </button>
                        @else
                            {{-- Single point-based claim button (uses required_points or alternative_points) --}}
                            @if($requiredPoints > 0)
                                <button class="{{ $btnClass }}" data-promo-id="{{ $promo->id }}" data-points="{{ $requiredPoints }}" {{ $btnDisabled }} title="{{ $btnTitle }}">
                                    <i class="fas fa-gift"></i>
                                    Ambil dengan {{ number_format($requiredPoints, 0, ',', '.') }} poin
                                </button>
                            @else
                                {{-- Fallback: always render a point-based claim button using the computed $requiredPoints
                                     so the button text and `data-points` always matches the card requirement (e.g. 3000 poin) --}}
                                <button class="{{ $btnClass }} claim-promo-points-btn" data-promo-id="{{ $promo->id }}" data-points="{{ $requiredPoints }}" {{ $btnDisabled }} title="{{ $btnTitle }}">
                                    <i class="fas fa-gift"></i>
                                    Ambil dengan {{ number_format($requiredPoints, 0, ',', '.') }} poin
                                </button>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- improved pagination spacing -->
    <div class="row mt-5">
        <div class="col-12">
            {{ $promos->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @else
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <i class="fas fa-inbox fa-4x text-muted mb-3 opacity-50"></i>
                    <h5 class="text-muted">Belum ada promo aktif</h5>
                    <p class="text-muted small">Silakan cek kembali nanti untuk promo terbaru</p>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Modal untuk claim success -->
<div class="modal fade" id="voucherClaimedModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-success text-white border-0">
                <h5 class="modal-title">
                    <i class="fas fa-check-circle"></i> Voucher Berhasil Diklaim!
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-3">Selamat! Voucher Anda telah berhasil diklaim.</p>
                
                <div class="alert alert-info mb-3">
                    <strong>Kode Voucher Anda:</strong>
                    <div class="mt-2 p-3 bg-white rounded border border-info">
                        <code id="voucherCode" style="font-size: 1.2rem; font-weight: bold;">ABC12345</code>
                    </div>
                </div>

                <p class="text-muted small mb-0">
                    <i class="fas fa-info-circle"></i>
                    Gunakan kode ini saat melakukan top-up untuk mendapatkan diskon!
                </p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="{{ route('voucher.index') }}" class="btn btn-success">
                    <i class="fas fa-ticket-alt"></i> Lihat Voucher Saya
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk poin tidak cukup -->
<div class="modal fade" id="insufficientPointsModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0">
            <div class="modal-header bg-warning text-dark border-0">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-circle"></i> Poin Tidak Cukup
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <p id="insufficientPointsMessage" class="mb-2">Poin loyalty Anda tidak mencukupi untuk klaim promo ini.</p>
                <div class="alert alert-light border">
                    <div><strong>Diperlukan:</strong> <span id="requiredPoints">0</span> poin</div>
                    <div class="mt-2"><strong>Saldo Anda:</strong> <span id="currentPoints">0</span> poin</div>
                </div>
                <p class="text-muted small mb-0">Kumpulkan poin lebih dulu atau pilih promo lain.</p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="{{ route('wallet.topup') }}" class="btn btn-warning">
                    <i class="fas fa-wallet"></i> Tambah Poin
                </a>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const claimBtns = document.querySelectorAll('.claim-promo-btn');
    const claimPointBtns = document.querySelectorAll('.claim-promo-points-btn');
    const voucherModal = new bootstrap.Modal(document.getElementById('voucherClaimedModal'));

    // Configure how success is displayed: 'modal' | 'toast' | 'both'
    // Default: show only the modal (pilih salah satu aja)
    const successDisplay = 'modal';

    // Parse initial points from server-rendered element
    function parseCurrentPoints() {
        const el = document.getElementById('currentPointsDisplay');
        if (!el) return 0;
        // remove non-digits
        const digits = el.textContent.replace(/[^0-9]/g, '') || '0';
        return parseInt(digits, 10);
    }

    function updatePointButtons(currentPts) {
        // enable/disable point buttons based on current points
        document.querySelectorAll('[data-points]').forEach(btn => {
            const pts = parseInt(btn.getAttribute('data-points')) || 0;
            if (currentPts < pts) {
                btn.setAttribute('disabled', 'disabled');
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-outline-secondary');
                btn.classList.add('disabled');
                btn.title = 'Poin tidak cukup';
            } else {
                btn.removeAttribute('disabled');
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('btn-outline-primary');
                btn.classList.remove('disabled');
                btn.title = '';
            }
        });

        // also check promotional cost buttons (data-promo-id without data-points rely on promo.required_points)
        document.querySelectorAll('[data-required-points]').forEach(b => {
            const pts = parseInt(b.getAttribute('data-required-points')) || 0;
            if (currentPts < pts) {
                b.setAttribute('disabled', 'disabled');
                b.classList.remove('btn-warning');
                b.classList.add('btn-secondary');
                b.classList.add('disabled');
                b.title = 'Poin tidak cukup';
            } else {
                b.removeAttribute('disabled');
                b.classList.remove('btn-secondary');
                b.classList.add('btn-warning');
                b.classList.remove('disabled');
                b.title = '';
            }
        });
    }

    // Initial update
    let currentPointsValue = parseCurrentPoints();
    updatePointButtons(currentPointsValue);

    claimBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const promoId = this.getAttribute('data-promo-id');
            claimPromo(promoId, this, null);
        });
    });

    claimPointBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const promoId = this.getAttribute('data-promo-id');
            const points = parseInt(this.getAttribute('data-points')) || null;
            // client-side guard: if not enough points, show insufficient modal and return
            if (points !== null && currentPointsValue < points) {
                document.getElementById('requiredPoints').textContent = points;
                document.getElementById('currentPoints').textContent = currentPointsValue;
                const insufficientModal = new bootstrap.Modal(document.getElementById('insufficientPointsModal'));
                insufficientModal.show();
                return;
            }
            claimPromo(promoId, this, points);
        });
    });

    function claimPromo(promoId, button, points = null) {
        // Disable button & show loading
        button.disabled = true;
        const originalHTML = button.innerHTML;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';

        // AJAX request
        const body = (points !== null) ? { points } : {};

        fetch(`/promo/${promoId}/claim`, {
            method: 'POST',
            credentials: 'same-origin', // include session cookie for Laravel auth
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(body)
        })
        .then(response => {
            const ct = response.headers.get('content-type') || '';
            if (!response.ok) {
                // try parse json error body, otherwise text
                if (ct.includes('application/json')) {
                    return response.json().then(err => Promise.reject(err));
                }
                return response.text().then(t => Promise.reject({ message: t || `HTTP ${response.status}` }));
            }
            if (ct.includes('application/json')) return response.json();
            return response.text().then(t => ({ success: false, message: t }));
        })
        .then(data => {
            if (data.success) {
                // log response for debugging if something unexpected happens
                console.log('Claim response:', data);

                // Update all buttons for this promo id to show claimed state (do this first)
                document.querySelectorAll(`[data-promo-id="${promoId}"]`).forEach(b => {
                    try {
                        b.className = 'btn btn-secondary w-100';
                        b.innerHTML = '<i class="fas fa-check-circle"></i> Sudah Diklaim';
                        b.disabled = true;
                    } catch (err) {
                        // ignore
                    }
                });

                // Also add a 'Sudah Diklaim' badge in the promo card status area, if not already present
                document.querySelectorAll(`[data-promo-id="${promoId}"]`).forEach(b => {
                    try {
                        const card = b.closest('.card');
                        if (!card) return;
                        const statusWrap = card.querySelector('.promo-status');
                        if (!statusWrap) return;
                        // If a secondary 'Sudah Diklaim' badge doesn't exist, append it
                        if (!statusWrap.querySelector('.badge.bg-secondary')) {
                            const badge = document.createElement('span');
                            badge.className = 'badge bg-secondary ms-2';
                            badge.innerHTML = '<i class="fas fa-check"></i> Sudah Diklaim';
                            statusWrap.appendChild(badge);
                        }
                    } catch (err) {
                        // ignore
                    }
                });

                // Safely read voucher code and promo name with fallbacks so UI doesn't show unexpected single-char values
                var voucherCodeText = (data && data.voucher && data.voucher.code) ? String(data.voucher.code) : '—';
                var voucherPromoName = (data && data.voucher && data.voucher.promo_name) ? String(data.voucher.promo_name) : 'Voucher Anda';

                // Show modal dengan kode voucher
                var voucherEl = document.getElementById('voucherCode');
                if (voucherEl) voucherEl.textContent = voucherCodeText;

                if (successDisplay === 'modal' || successDisplay === 'both') {
                    voucherModal.show();
                }

                // Show toast only if configured to do so
                if (successDisplay === 'toast' || successDisplay === 'both') {
                    showToast(`Voucher "${voucherPromoName}" berhasil diklaim!`, 'success');
                }

                // Update current points display if provided and refresh enabled/disabled buttons
                if (data.current_points !== undefined && document.getElementById('currentPointsDisplay')) {
                    document.getElementById('currentPointsDisplay').textContent = new Intl.NumberFormat('id-ID').format(data.current_points) + ' poin';
                    showToast('Sisa poin: ' + new Intl.NumberFormat('id-ID').format(data.current_points) + ' poin', 'info');
                    currentPointsValue = parseInt(data.current_points, 10) || 0;
                    updatePointButtons(currentPointsValue);
                }
            } else {
                // Handle insufficient points specifically
                if (data.code && data.code === 'insufficient_points') {
                    button.disabled = false;
                    button.innerHTML = originalHTML;
                    // Populate modal with details
                    document.getElementById('requiredPoints').textContent = data.required_points ?? 0;
                    document.getElementById('currentPoints').textContent = data.current_points ?? 0;
                    const msg = data.message || 'Poin loyalty Anda tidak mencukupi untuk klaim promo ini.';
                    document.getElementById('insufficientPointsMessage').textContent = msg;
                    const insufficientModal = new bootstrap.Modal(document.getElementById('insufficientPointsModal'));
                    insufficientModal.show();
                    return;
                }

                button.disabled = false;
                button.innerHTML = originalHTML;
                showToast(data.message || 'Gagal mengklaim voucher', 'error');
            }
        })
        .catch(error => {
            console.error('Claim error:', error);
            button.disabled = false;
            button.innerHTML = originalHTML;

            // If server returned an object with message, use it
            const msg = (error && (error.message || error.msg)) || 'Terjadi kesalahan. Silakan coba lagi.';
            // If 419 (CSRF/session) or redirect happened, suggest re-login
            if (error && (error.status === 419 || (typeof error === 'string' && error.toLowerCase().includes('session')))) {
                showToast('Sesi berakhir. Silakan login kembali.', 'error');
            } else {
                showToast(msg, 'error');
            }
        });
    }

    function showToast(message, type = 'info') {
        const bgClass = {
            'success': 'bg-success',
            'error': 'bg-danger',
            'info': 'bg-info',
            'warning': 'bg-warning'
        }[type] || 'bg-info';

        const toast = document.createElement('div');
        toast.className = `alert ${bgClass} text-white position-fixed bottom-0 end-0 m-3 shadow`;
        toast.style.zIndex = '9999';
        toast.style.maxWidth = '350px';
        toast.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'times-circle' : 'info-circle'} me-2"></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
});
</script>
@endsection

@endsection