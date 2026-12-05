@extends('layouts.app')

@section('title', 'Verifikasi Email - INS IndoNewsSpecial')

@section('content')
    <section class="whats-news-area pt-50 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-8 mx-auto">
                    <div class="section-tittle mb-30 text-center">
                        <h3>Verifikasi Email</h3>
                    </div>
                    <div class="card mb-4 text-center">
                        <div class="card-body">
                            <i class="fas fa-envelope fa-3x mb-3 text-primary"></i>
                            <h5>Periksa Email Anda</h5>
                            <p>Kami telah mengirimkan link verifikasi ke alamat email Anda. Silakan buka email dan klik link verifikasi untuk mengaktifkan akun Anda.</p>
                            <p><strong>Email:</strong> {{ auth()->user()->email }}</p>

                            <form method="POST" action="{{ route('verification.send') }}" class="mt-4">
                                @csrf
                                <button type="submit" class="button button-contactForm boxed-btn">Kirim Ulang Link Verifikasi</button>
                            </form>

                            <div class="mt-3">
                                <a href="{{ route('logout') }}" class="button button-contactForm boxed-btn" style="background:#dc3545;">Keluar</a>
                            </div>
                        </div>
                    </div>

                    @if (session('message'))
                        <div class="alert alert-info mt-3">{{ session('message') }}</div>
                    @endif

                    @if (session('success'))
                        <div class="alert alert-success mt-3">{{ session('success') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection