@extends('layouts.app')

@section('title', 'Checkout - INS IndoNewsSpecial')

@section('content')
    <section class="whats-news-area pt-50 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-8 mx-auto">
                    <div class="section-tittle mb-30 text-center">
                        <h3>Checkout Membership</h3>
                    </div>

                    @if (isset($plan))
                        <div class="card mb-4">
                            <div class="card-body text-center">
                                <h5>{{ $plan->name }}</h5>
                                <p>{{ $plan->description ?? 'Paket membership premium' }}</p>
                                <p><strong>{{ number_format($plan->price, 0, ',', '.') }} {{ $plan->currency }}</strong></p>
                                <p>{{ $plan->duration_days }} hari</p>
                            </div>
                        </div>
                    @endif

                    @if (isset($error))
                        <div class="alert alert-danger">{{ $error }}</div>
                    @endif

                    <form action="{{ route('membership.order', $plan->id ?? null) }}" method="POST" class="contact_form">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Metode Pembayaran</label>
                                    <select name="payment_method" class="form-control" required>
                                        <option value="">-- Pilih Metode --</option>
                                        <option value="bank_transfer">Transfer Bank</option>
                                        <option value="e_wallet">Dompet Digital</option>
                                        <option value="credit_card">Kartu Kredit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Catatan</label>
                                    <textarea name="notes" class="form-control" rows="3" placeholder="Catatan tambahan (opsional)"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-4 text-center">
                            <button type="submit" class="button button-contactForm boxed-btn">Buat Order &amp; Bayar</button>
                        </div>
                    </form>

                    <div class="mt-3 text-center">
                        <a href="{{ route('membership.index') }}" class="text-sm">Kembali ke Paket</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection