@extends('layouts.app')

@section('title', 'Login - INS IndoNewsSpecial')

@section('content')
    <section class="whats-news-area pt-50 pb-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-8 mx-auto">
                    <div class="section-tittle mb-30 text-center">
                        <h3>Masuk ke Akun</h3>
                    </div>
                    <form action="{{ route('login') }}" method="POST" class="contact_form">
                        @csrf
                        <div class="row">
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Masukkan email" value="{{ old('email') }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-group">
                                    <label>Password</label>
                                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Masukkan password" required>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group mt-4 text-center">
                            <button type="submit" class="button button-contactForm boxed-btn">Masuk</button>
                        </div>
                    </form>
                    <div class="mt-3 text-center">
                        <p>Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection