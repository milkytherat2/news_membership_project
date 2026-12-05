@extends('layouts.app')

@section('title', 'Akun Saya - INS IndoNewsSpecial')

@section('content')
    <section class="whats-news-area pt-50 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-10 mx-auto">
                    <div class="section-tittle mb-30 text-center">
                        <h3>Akun Saya</h3>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5>Informasi Profil</h5>
                            <p><strong>Nama:</strong> {{ auth()->user()->name }}</p>
                            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
                            <p><strong>Terdaftar sejak:</strong> {{ auth()->user()->created_at->format('d M Y') }}</p>
                        </div>
                    </div>

                    <div class="card mb-4">
                        <div class="card-body">
                            <h5>Status Membership</h5>
                            @if (isset($subscription) && $subscription->status === 'active')
                                <div class="alert alert-success">
                                    <strong>Aktif</strong> - Paket: {{ $subscription->membership_plan->name }}<br>
                                    Berlaku hingga: {{ $subscription->ends_at->format('d M Y') }}
                                </div>
                            @elseif (isset($subscription) && $subscription->status === 'pending')
                                <div class="alert alert-warning">
                                    <strong>Pending</strong> - Menunggu verifikasi pembayaran.
                                </div>
                            @elseif (isset($subscription) && $subscription->status === 'expired')
                                <div class="alert alert-danger">
                                    <strong>Kedaluwarsa</strong> - Masa membership telah berakhir.
                                </div>
                            @else
                                <div class="alert alert-info">
                                    Anda belum memiliki membership.
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="text-center mt-4">
                        <a href="{{ route('account.payments') }}" class="button button-contactForm boxed-btn">Riwayat Pembayaran</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection