@extends('layouts.app')

@section('title', 'Daftar Berita - INS IndoNewsSpecial')

@section('content')
    <!-- Start Youtube -->
    <div class="youtube-area">
        <div class="container">
            <!-- Hot Aimated News Tittle-->
            <div class="row">
                <div class="col-lg-12">
                    <div class="trending-tittle">
                        <strong>Trending now</strong>
                        <!-- <p>Rem ipsum dolor sit amet, consectetur adipisicing elit.</p> -->
                        <div class="trending-animated">
                            <ul id="js-news" class="js-hidden">
                                <li class="news-item">Selamat datang di INS IndoNewsSpecial</li>
                                <li class="news-item">Baca artikel premium dengan membership aktif</li>
                                <li class="news-item">Berita terbaru dan terpercaya setiap hari</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="video-items-active">
                        <div class="video-items text-center">
                            <iframe src="https://www.youtube.com/embed/CicQIuG8hBo" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                        <div class="video-items text-center">
                            <iframe src="https://www.youtube.com/embed/rIz00N40bag" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                        <div class="video-items text-center">
                            <iframe src="https://www.youtube.com/embed/CONfhrASy44" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                        <div class="video-items text-center">
                            <iframe src="https://www.youtube.com/embed/lq6fL2ROWf8" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                        <div class="video-items text-center">
                            <iframe src="https://www.youtube.com/embed/0VxlQlacWV4" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    </div>
                </div>
            </div>
            <div class="video-info">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="video-caption">
                            <div class="top-caption">
                                <span class="color1">Politics</span>
                            </div>
                            <div class="bottom-caption">
                                <h2>Selamat Datang di INS IndoNewsSpecial Winner Contest At Look of the year</h2>
                                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod ipsum dolor sit. Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod ipsum dolor sit. Lorem ipsum dolor sit amet consectetur adipisicing elit sed do eiusmod ipsum dolor sit lorem ipsum dolor sit.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="testmonial-nav text-center">
                            <div class="single-video">
                                <iframe src="https://www.youtube.com/embed/CicQIuG8hBo" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                <div class="video-intro">
                                    <h4>Selamat Datang di INS IndoNewsSpecial Winner Contest</h4>
                                </div>
                            </div>
                            <div class="single-video">
                                <iframe src="https://www.youtube.com/embed/rIz00N40bag" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                <div class="video-intro">
                                    <h4>Selamat Datang di INS IndoNewsSpecial Winner Contest</h4>
                                </div>
                            </div>
                            <div class="single-video">
                                <iframe src="https://www.youtube.com/embed/CONfhrASy44" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                <div class="video-intro">
                                    <h4>Selamat Datang di INS IndoNewsSpecial Winner Contest</h4>
                                </div>
                            </div>
                            <div class="single-video">
                                <iframe src="https://www.youtube.com/embed/lq6fL2ROWf8" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                <div class="video-intro">
                                    <h4>Selamat Datang di INS IndoNewsSpecial Winner Contest</h4>
                                </div>
                            </div>
                            <div class="single-video">
                                <iframe src="https://www.youtube.com/embed/0VxlQlacWV4" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                                <div class="video-intro">
                                    <h4>Selamat Datang di INS IndoNewsSpecial Winner Contest</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Start youtube -->
    <!-- About US Start -->
    <div class="about-area">
        <div class="container">
                <!-- Hot Aimated News Tittle-->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="trending-tittle">
                            <strong>Trending now</strong>
                            <!-- <p>Rem ipsum dolor sit amet, consectetur adipisicing elit.</p> -->
                            <div class="trending-animated">
                                <ul id="js-news" class="js-hidden">
                                    <li class="news-item">Selamat datang di INS IndoNewsSpecial</li>
                                    <li class="news-item">Baca artikel premium dengan membership aktif</li>
                                    <li class="news-item">Berita terbaru dan terpercaya setiap hari</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
               <div class="row">
                   <div class="col-lg-8">
                       <!-- Trending Tittle -->
                       <div class="about-right mb-90">
                           <div class="about-img">
                               <img src="{{ asset('news-assets/img/trending/trending_top.jpg') }}" alt="">
                           </div>
                           <div class="section-tittle mb-30 pt-30">
                               <h3>Selamat Datang di INS IndoNewsSpecial</h3>
                           </div>
                           <div class="about-prea">
                               <p class="about-pera1 mb-25">Selamat datang di halaman daftar berita INS IndoNewsSpecial. Di sini Anda dapat menemukan berbagai artikel terbaru dari berbagai kategori.</p>
                               <p class="about-pera1 mb-25">Artikel gratis dapat dibaca oleh semua pengunjung, sementara artikel premium memerlukan membership aktif.</p>
                               <p class="about-pera1 mb-25">
                                   Bergabunglah sebagai member untuk mendapatkan akses penuh ke semua artikel premium kami.
                               </p>
                           </div>
                           @guest
                               <div class="alert alert-info mt-3">
                                   Anda belum login. <a href="{{ route('login') }}">Login</a> atau <a href="{{ route('register') }}">Register</a> untuk melihat artikel premium.
                               </div>
                           @endauth
                           <div class="section-tittle">
                               <h3>Daftar Artikel</h3>
                           </div>
                           <div class="row">
                               <div class="col-lg-6 col-md-6">
                                   <div class="single-what-news mb-100">
                                       <div class="what-img">
                                           <img src="{{ asset('news-assets/img/news/whatNews1.jpg') }}" alt="">
                                       </div>
                                       <div class="what-cap">
                                           <span class="color1">Terkini</span>
                                           <h4><a href="{{ route('news.show', 'berita-terkini-1') }}">Berita Terkini Nomor 1</a></h4>
                                       </div>
                                   </div>
                               </div>
                               <div class="col-lg-6 col-md-6">
                                   <div class="single-what-news mb-100">
                                       <div class="what-img">
                                           <img src="{{ asset('news-assets/img/news/whatNews2.jpg') }}" alt="">
                                       </div>
                                       <div class="what-cap">
                                           <span class="color1">Terkini</span>
                                           <h4><a href="{{ route('news.show', 'berita-terkini-2') }}">Berita Terkini Nomor 2</a></h4>
                                       </div>
                                   </div>
                               </div>
                               <div class="col-lg-6 col-md-6">
                                   <div class="single-what-news mb-100">
                                       <div class="what-img">
                                           <img src="{{ asset('news-assets/img/news/whatNews3.jpg') }}" alt="">
                                       </div>
                                       <div class="what-cap">
                                           <span class="color1">Terkini</span>
                                           <h4><a href="{{ route('news.show', 'berita-terkini-3') }}">Berita Terkini Nomor 3</a></h4>
                                       </div>
                                   </div>
                               </div>
                               <div class="col-lg-6 col-md-6">
                                   <div class="single-what-news mb-100">
                                       <div class="what-img">
                                           <img src="{{ asset('news-assets/img/news/whatNews4.jpg') }}" alt="">
                                       </div>
                                       <div class="what-cap">
                                           <span class="color1">Premium</span>
                                           <h4><a href="{{ route('news.show', 'artikel-premium-1') }}">Artikel Premium Khusus Member</a></h4>
                                       </div>
                                   </div>
                               </div>
                           </div>
                           <div class="social-share pt-30">
                               <div class="section-tittle">
                                   <h3 class="mr-20">Bagikan:</h3>
                                   <ul>
                                       <li><a href="#"><img src="{{ asset('news-assets/img/news/icon-ins.png') }}" alt=""></a></li>
                                       <li><a href="#"><img src="{{ asset('news-assets/img/news/icon-fb.png') }}" alt=""></a></li>
                                       <li><a href="#"><img src="{{ asset('news-assets/img/news/icon-tw.png') }}" alt=""></a></li>
                                       <li><a href="#"><img src="{{ asset('news-assets/img/news/icon-yo.png') }}" alt=""></a></li>
                                   </ul>
                               </div>
                           </div>
                       </div>
                       <!-- From -->
                       <div class="row">
                           <div class="col-lg-8">
                               <form class="form-contact contact_form mb-80" action="#" method="post" id="contactForm" novalidate="novalidate">
                                   <div class="row">
                                       <div class="col-12">
                                           <div class="form-group">
                                               <textarea class="form-control w-100 error" name="message" id="message" cols="30" rows="9" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter Message'" placeholder="Enter Message"></textarea>
                                           </div>
                                       </div>
                                       <div class="col-sm-6">
                                           <div class="form-group">
                                               <input class="form-control error" name="name" id="name" type="text" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter your name'" placeholder="Enter your name">
                                           </div>
                                       </div>
                                       <div class="col-sm-6">
                                           <div class="form-group">
                                               <input class="form-control error" name="email" id="email" type="email" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter email address'" placeholder="Email">
                                           </div>
                                       </div>
                                       <div class="col-12">
                                           <div class="form-group">
                                               <input class="form-control error" name="subject" id="subject" type="text" onfocus="this.placeholder = ''" onblur="this.placeholder = 'Enter Subject'" placeholder="Enter Subject">
                                           </div>
                                       </div>
                                   </div>
                                   <div class="form-group mt-3">
                                       <button type="submit" class="button button-contactForm boxed-btn">Send</button>
                                   </div>
                               </form>
                           </div>
                       </div>
                   </div>
                   <div class="col-lg-4">
                       <!-- Section Tittle -->
                       <div class="section-tittle mb-40">
                           <h3>Ikuti Kami</h3>
                       </div>
                       <!-- Flow Socail -->
                       <div class="single-follow mb-45">
                           <div class="single-box">
                               <div class="follow-us d-flex align-items-center">
                                   <div class="follow-social">
                                       <a href="#"><img src="{{ asset('news-assets/img/news/icon-fb.png') }}" alt=""></a>
                                   </div>
                                   <div class="follow-count">
                                       <span>8,045</span>
                                       <p>Penggemar</p>
                                   </div>
                               </div>
                               <div class="follow-us d-flex align-items-center">
                                   <div class="follow-social">
                                       <a href="#"><img src="{{ asset('news-assets/img/news/icon-tw.png') }}" alt=""></a>
                                   </div>
                                   <div class="follow-count">
                                       <span>8,045</span>
                                       <p>Penggemar</p>
                                   </div>
                               </div>
                               <div class="follow-us d-flex align-items-center">
                                   <div class="follow-social">
                                       <a href="#"><img src="{{ asset('news-assets/img/news/icon-ins.png') }}" alt=""></a>
                                   </div>
                                   <div class="follow-count">
                                       <span>8,045</span>
                                       <p>Penggemar</p>
                                   </div>
                               </div>
                               <div class="follow-us d-flex align-items-center">
                                   <div class="follow-social">
                                       <a href="#"><img src="{{ asset('news-assets/img/news/icon-yo.png') }}" alt=""></a>
                                   </div>
                                   <div class="follow-count">
                                       <span>8,045</span>
                                       <p>Penggemar</p>
                                   </div>
                               </div>
                           </div>
                       </div>
                       <!-- New Poster -->
                       <div class="news-poster d-none d-lg-block">
                           <img src="{{ asset('news-assets/img/news/news_card.jpg') }}" alt="">
                       </div>
                   </div>
               </div>
           </div>
    </div>
    <!-- About US End -->
@endsection