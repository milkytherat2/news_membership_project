@extends('layouts.app')

@section('title', 'Status Pembayaran - INS IndoNewsSpecial')

@section('content')
    <section class="whats-news-area pt-50 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-8 mx-auto">
                    <div class="section-tittle mb-30 text-center">
                        <h3>Status Pembayaran</h3>
                    </div>

                    @if (isset($payment))
                        <div class="card mb-4 text-center">
                            <div class="card-body">
                                <h5>Order #{{ $payment->order_number }}</h5>
                                <p>Paket: {{ $payment->subscription->membership_plan->name ?? '-' }}</p>
                                <p>Jumlah: {{ number_format($payment->amount, 0, ',', '.') }} {{ $payment->currency }}</p>
                                <p>Status: <strong class="text-{{ $payment->status === 'paid' ? 'success' : ($payment->status === 'failed' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($payment->status) }}
                                </strong></p>

                                @if ($payment->status === 'paid')
                                    <div class="alert alert-success mt-3">
                                        Pembayaran berhasil diverifikasi. Membership Anda sudah aktif.
                                    </div>
                                    <a href="{{ route('account') }}" class="button button-contactForm boxed-btn">Lihat Akun</a>
                                @elseif ($payment->status === 'failed')
                                    <div class="alert alert-danger mt-3">
                                        Pembayaran gagal. Silakan coba lagi.
                                    </div>
                                    <a href="{{ route('membership.index') }}" class="button button-contactForm boxed-btn">Coba Lagi</a>
                                @else
                                    <div class="alert alert-info mt-3">
                                        Pembayaran sedang diproses. Silakan tunggu verifikasi dari server.
                                    </div>
                                    <a href="{{ route('account.payments') }}" class="button button-contactForm boxed-btn">Lihat Riwayat</a>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning text-center">
                            Data pembayaran tidak ditemukan.
                        </div>
                        <a href="{{ route('membership.index') }}" class="button button-contactForm boxed-btn">Kembali ke Membership</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection