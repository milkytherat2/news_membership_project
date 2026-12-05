@extends('layouts.app')

@section('title', 'Membership - INS IndoNewsSpecial')

@section('content')
    <section class="whats-news-area pt-50 pb-20">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="section-tittle mb-30">
                        <h3>Membership INS IndoNewsSpecial</h3>
                    </div>
                    <p>Akses artikel premium selama membership Anda aktif. Pilih paket yang sesuai dengan kebutuhan Anda.</p>

                    @if (count($plans) === 0)
                        <div class="alert alert-info">
                            Saat ini belum ada paket membership yang tersedia.
                        </div>
                    @else
                        <div class="row">
                            @foreach ($plans as $plan)
                                <div class="col-lg-4 col-md-6">
                                    <div class="single-what-news mb-100">
                                        <div class="what-cap">
                                            <span class="color1">{{ $plan->name }}</span>
                                            <h4>{{ $plan->name }}</h4>
                                            <p>{{ $plan->description ?? 'Paket membership premium' }}</p>
                                            <p><strong>{{ number_format($plan->price, 0, ',', '.') }} {{ $plan->currency }}</strong></p>
                                            <p>{{ $plan->duration_days }} hari</p>
                                            @auth
                                                <a href="{{ route('membership.checkout', $plan->id) }}" class="button button-contactForm boxed-btn">Pilih Paket</a>
                                            @else
                                                <a href="{{ route('login') }}" class="button button-contactForm boxed-btn">Login untuk Beli</a>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif

                    @auth
                        <div class="mt-5">
                            <div class="section-tittle">
                                <h3>Status Membership Anda</h3>
                            </div>
                            @if (isset($hasActiveMembership) && $hasActiveMembership)
                                <div class="alert alert-success">
                                    Membership Anda aktif dan dapat mengakses artikel premium.
                                </div>
                            @else
                                <div class="alert alert-warning">
                                    Anda belum memiliki membership aktif. Berlangganan sekarang untuk mengakses artikel premium.
                                </div>
                            @endif
                        </div>
                    @endauth
                </div>
                <div class="col-lg-4">
                    <div class="section-tittle mb-40">
                        <h3>Manfaat Membership</h3>
                    </div>
                    <ul>
                        <li><i class="ti-check"></i> Akses artikel premium tanpa batas</li>
                        <li><i class="ti-check"></i> Konten eksklusif untuk member</li>
                        <li><i class="ti-check"></i> Pembaruan berita secara real-time</li>
                        <li><i class="ti-check"></i> Dukungan prioritas</li>
                    </ul>
                    <div class="news-poster d-none d-lg-block">
                        <img src="{{ asset('news-assets/img/news/news_card.jpg') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection