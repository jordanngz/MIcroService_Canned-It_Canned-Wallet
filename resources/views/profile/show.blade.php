@extends('layouts.app')

@section('title', 'Profile - Canned It')

@section('content')
<div class="container-xxl">
    <div class="row justify-content-center mt-4">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-user"></i> Profil Saya</h5>
                    <a href="#" class="btn btn-sm btn-outline-secondary">Edit Profil</a>
                </div>
                <div class="card-body">
                    @php
                        $user = Auth::user();
                        $balance = $user->emoneyBalance ?? null;
                    @endphp

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1 text-muted">Nama</p>
                            <h5>{{ $user->name }}</h5>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted">Email</p>
                            <h5>{{ $user->email }}</h5>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1 text-muted">Nomor Telepon</p>
                            <h5>{{ $user->phone ?? '-' }}</h5>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted">Member Sejak</p>
                            <h5>{{ $user->created_at->format('d M Y') }}</h5>
                        </div>
                    </div>

                    <hr>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="mb-1 text-muted">Saldo E-Money</p>
                            <h3 class="text-success">Rp {{ number_format($balance->balance ?? 0, 0, ',', '.') }}</h3>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-1 text-muted">Total Top-Up</p>
                            <h5>Rp {{ number_format($balance->total_topup ?? 0, 0, ',', '.') }}</h5>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <a href="{{ route('wallet.topup') }}" class="btn btn-primary w-100">
                                <i class="fas fa-plus-circle"></i> Top-Up Sekarang
                            </a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('voucher.index') }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-ticket-alt"></i> Lihat Voucher Saya
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h6 class="mb-0"><i class="fas fa-history"></i> Ringkasan Aktivitas</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small mb-2">Riwayat top-up, penggunaan voucher, dan aktivitas akun akan tampil di sini.</p>
                    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">Kembali ke Dashboard</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
