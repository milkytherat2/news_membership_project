@extends('layouts.app')

@section('title', 'Riwayat Pembayaran - INS IndoNewsSpecial')

@section('content')
    <section class="whats-news-area pt-50 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-10 mx-auto">
                    <div class="section-tittle mb-30 text-center">
                        <h3>Riwayat Pembayaran</h3>
                    </div>

                    @if (count($payments) === 0)
                        <div class="alert alert-info text-center">
                            Belum ada riwayat pembayaran.
                        </div>
                    @else
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Order Number</th>
                                    <th>Paket</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($payments as $payment)
                                    <tr>
                                        <td>{{ $payment->order_number }}</td>
                                        <td>{{ $payment->subscription->membership_plan->name ?? '-' }}</td>
                                        <td>{{ number_format($payment->amount, 0, ',', '.') }} {{ $payment->currency }}</td>
                                        <td>
                                            <span class="badge bg-{{ $payment->status === 'paid' ? 'success' : ($payment->status === 'failed' ? 'danger' : 'warning') }}">
                                                {{ ucfirst($payment->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $payment->created_at->format('d M Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif

                    <div class="text-center mt-4">
                        <a href="{{ route('account') }}" class="button button-contactForm boxed-btn">Kembali ke Akun</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection