<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSRent - Rental PlayStation Murah & Modern</title>
    
    <!-- Menggunakan Font Modern: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;500;700;800&display=swap" rel="stylesheet">
    
    <!-- Menggunakan Tailwind CSS (via CDN) untuk styling cepat dan modern -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Konfigurasi Tailwind untuk warna custom -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        'brand-dark': '#0f172a',
                        'brand-purple': '#7c3aed',
                        'brand-pink': '#db2777',
                    }
                }
            }
        }
    </script>

    <style>
        /* CSS Kustom untuk Efek Tambahan */
        
        /* Scroll Snap Settings */
        .snap-container {
            scroll-snap-type: y mandatory;
            overflow-y: scroll;
            height: 100vh;
            scroll-behavior: smooth;
        }

        .snap-section {
            scroll-snap-align: start;
            height: 100vh;
            width: 100%;
            position: relative;
        }

        /* Sembunyikan scrollbar tapi tetap bisa scroll */
        .snap-container::-webkit-scrollbar {
            display: none;
        }
        .snap-container {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* Background Animation Logic (Sesuai Logic Lama) */
        .bg-slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1.5s ease-in-out, transform 6s ease; /* Tambah transform untuk zoom effect */
            z-index: 0;
        }

        .bg-slide.active {
            opacity: 1;
            transform: scale(1.05); /* Efek Zoom Halus */
        }

        /* Glassmorphism Effect */
        .glass-panel {
            background: rgba(15, 23, 42, 0.6); /* Dark semi-transparent */
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
        }

        /* Animasi Floating */
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }
        
        .animate-float-delayed {
            animation: float 6s ease-in-out infinite 2s; /* Delay agar sinkron */
        }

        /* Animasi Masuk (Fade In Up) */
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.8s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Gradient Text */
        .text-gradient {
            background: linear-gradient(to right, #c084fc, #f472b6);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
    </style>
</head>
<body class="bg-brand-dark text-white font-sans antialiased selection:bg-brand-pink selection:text-white">

<div class="snap-container">

    <!-- SECTION 1 - HERO / ANIMATED BACKGROUND -->
    <section class="snap-section flex items-center justify-center relative overflow-hidden">
        
        {{-- Background Slides --}}
        <div class="bg-slide active" style="background-image: url('https://images.unsplash.com/photo-1606144042614-b2417e99c4e3?w=1920&q=80');"></div>
        <div class="bg-slide" style="background-image: url('https://images.unsplash.com/photo-1622297845775-5ff3fef71d13?w=1920&q=80');"></div>
        <div class="bg-slide" style="background-image: url('https://images.unsplash.com/photo-1486401899868-0e435ed85128?w=1920&q=80');"></div>

        {{-- Gradient Overlay (Lebih Halus) --}}
        <div class="absolute inset-0 bg-gradient-to-b from-brand-dark/40 via-brand-dark/60 to-brand-dark z-0"></div>

        {{-- Content --}}
        <div class="content-layer relative z-10 max-w-5xl mx-auto px-6 text-center">
            
            <!-- Badge / Tag -->
            <div class="reveal inline-flex items-center gap-2 px-4 py-2 rounded-full glass-panel mb-8 hover:bg-white/10 transition duration-300 cursor-default">
                <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                <span class="text-xs md:text-sm font-medium tracking-wide text-gray-200">OPEN DAILY • 24 JAM</span>
            </div>

            <h1 class="reveal text-5xl md:text-7xl lg:text-8xl font-extrabold tracking-tight mb-6 leading-tight drop-shadow-2xl">
                MAIN GAME <br>
                <span class="text-gradient">LEBIH SERU</span>
            </h1>

            <p class="reveal text-lg md:text-xl text-gray-300 max-w-2xl mx-auto mb-10 leading-relaxed font-light">
                Selamat datang di Rental PS BAMSV. Nikmati pengalaman bermain game terbaik dengan peralatan lengkap, harga murah, dan pastinya <span class="text-white font-semibold">anti ribet</span>.
            </p>

            <!-- Buttons -->
            <div class="reveal flex flex-col sm:flex-row gap-4 justify-center mb-16">
                <a href="/login" 
                   class="group relative px-8 py-4 bg-white text-brand-dark font-bold rounded-full hover:bg-gray-100 transition duration-300 shadow-[0_0_20px_rgba(255,255,255,0.3)] hover:shadow-[0_0_30px_rgba(255,255,255,0.5)] flex items-center justify-center gap-2 overflow-hidden">
                    <span>Mulai Sekarang</span>
                    <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </a>
                
                <a href="/register" 
                   class="px-8 py-4 glass-panel text-white font-bold rounded-full hover:bg-white/10 transition duration-300 border border-white/20 flex items-center justify-center gap-2">
                    <span>Daftar Akun</span>
                </a>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce cursor-pointer opacity-70 hover:opacity-100 transition">
                <p class="text-[10px] uppercase tracking-[0.2em] mb-2 text-center">Scroll</p>
                <svg class="w-6 h-6 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
            </div>
        </div>
    </section>

    <!-- SECTION 2 - WHY US -->
    <section class="snap-section flex items-center justify-center bg-brand-dark text-white relative overflow-hidden">
        <!-- Decorative blobs -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-brand-purple rounded-full mix-blend-multiply filter blur-[128px] opacity-40 animate-float"></div>
        <div class="absolute bottom-0 left-0 w-96 h-96 bg-brand-pink rounded-full mix-blend-multiply filter blur-[128px] opacity-40 animate-float-delayed"></div>

        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center relative z-10">
            
            <!-- TEXT -->
            <div class="order-2 md:order-1 space-y-6 reveal">
                <h2 class="text-4xl md:text-5xl font-bold leading-tight">
                    Kenapa Harus <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-emerald-400">Disini?</span>
                </h2>
                
                <p class="text-gray-300 text-lg leading-relaxed font-light">
                    Kami tidak hanya menyewakan konsol, tapi kami menyediakan <strong class="text-white">pengalaman</strong>. 
                    Kapan lagi kamu bisa membawa pulang hiburan premium ke rumah dengan harga yang sangat terjangkau di kantong pelajar dan mahasiswa?
                </p>

                <ul class="space-y-4 mt-4">
                    <li class="flex items-center gap-3 glass-card p-4 rounded-xl hover:bg-white/5 transition cursor-default">
                        <div class="p-2 bg-green-500/20 rounded-lg text-green-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="font-medium">Harga Mahasiswa, Kualitas Sultan</span>
                    </li>
                    <li class="flex items-center gap-3 glass-card p-4 rounded-xl hover:bg-white/5 transition cursor-default">
                        <div class="p-2 bg-blue-500/20 rounded-lg text-blue-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <span class="font-medium">Aman, Terpercaya & Bersih</span>
                    </li>
                </ul>
            </div>

            <!-- IMAGE -->
            <div class="order-1 md:order-2 reveal delay-100">
                <div class="relative group">
                    <!-- Glow effect behind image -->
                    <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-emerald-600 rounded-2xl blur opacity-25 group-hover:opacity-50 transition duration-1000 group-hover:duration-200"></div>
                    <!-- Image Container -->
                    <div class="relative rounded-2xl overflow-hidden glass-card p-2">
                        <img
                            src="https://images.unsplash.com/photo-1606813907291-d86efa9b94db?w=800&q=80"
                            class="w-full h-[400px] object-cover rounded-xl transform transition duration-700 group-hover:scale-105"
                            alt="PlayStation Setup"
                        >
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- SECTION 3 - CTA FINAL -->
    <section class="snap-section flex items-center justify-center bg-brand-dark text-white relative">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 30px 30px;"></div>

        <div class="max-w-7xl mx-auto px-6 grid md:grid-cols-2 gap-12 items-center relative z-10">

            <!-- IMAGE CONTROLLER -->
            <div class="reveal delay-100">
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-tr from-brand-pink to-brand-purple rounded-full blur-3xl opacity-30 animate-pulse"></div>
                    <img
                        src="https://images.unsplash.com/photo-1486401899868-0e435ed85128?w=1920&q=80"
                        class="w-full h-[400px] object-cover rounded-xl transform transition duration-700 group-hover:scale-105"
                        alt="PlayStation Setup"
                    >
                </div>
            </div>

            <!-- TEXT & BUTTONS -->
            <div class="text-center md:text-left space-y-6 reveal">
                <h2 class="text-4xl md:text-5xl font-bold">
                    Siap untuk <br>
                    <span class="text-brand-pink">Menang?</span>
                </h2>

                <p class="text-gray-300 text-lg leading-relaxed">
                    Jangan cuma jadi penonton. Jadilah pemain utamanya! 
                    Daftar sekarang dan nikmati promo spesial untuk member baru. Seru, murah, dan pelayanan kami nomor satu! ❤️
                </p>

                <div class="flex flex-col sm:flex-row gap-4 pt-4 justify-center md:justify-start">
                    <a href="/login"
                       class="group px-8 py-4 bg-gradient-to-r from-brand-pink to-purple-600 text-white rounded-xl font-bold hover:shadow-lg hover:shadow-purple-500/30 transform hover:-translate-y-1 transition duration-300 flex items-center justify-center gap-2">
                        Login Sekarang
                        <svg class="w-5 h-5 transition-transform group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                    </a>

                    <a href="/register"
                       class="px-8 py-4 glass-panel text-white border border-white/20 rounded-xl font-bold hover:bg-white hover:text-brand-dark transform hover:-translate-y-1 transition duration-300">
                        Buat Akun
                    </a>
                </div>

                <!-- Social Proof / Testimoni Kecil -->
                <div class="pt-6 flex items-center justify-center md:justify-start gap-4 text-sm text-gray-400">
                    <div class="flex -space-x-2">
                        <img class="w-8 h-8 rounded-full border-2 border-brand-dark" src="https://i.pravatar.cc/100?img=1" alt="User">
                        <img class="w-8 h-8 rounded-full border-2 border-brand-dark" src="https://i.pravatar.cc/100?img=2" alt="User">
                        <img class="w-8 h-8 rounded-full border-2 border-brand-dark" src="https://i.pravatar.cc/100?img=3" alt="User">
                    </div>
                    <p>Dipercaya <span class="text-white font-bold">1000+</span> Gamers.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- FOOTER KECIL -->
    <footer class="py-6 text-center text-gray-500 text-sm bg-brand-dark border-t border-white/5">
        &copy; 2023 Rental PS BAMSV. All rights reserved.
    </footer>

</div>

<script>
    // --- LOGIC 1: BACKGROUND SLIDESHOW ANIMATION (DIPERTAHANKAN) ---
    const slides = document.querySelectorAll('.bg-slide');
    let currentSlide = 0;

    function nextSlide() {
        if(slides.length === 0) return;
        
        // Hapus class active dari slide saat ini
        slides[currentSlide].classList.remove('active');
        
        // Pindah ke slide berikutnya
        currentSlide = (currentSlide + 1) % slides.length;
        
        // Tambah class active ke slide baru
        slides[currentSlide].classList.add('active');
    }

    // Ganti background setiap 5 detik
    setInterval(nextSlide, 5000);


    // --- LOGIC 2: SCROLL ANIMATION (TAMBAHAN BIAR LEBIH MODERN) ---
    // Fungsi ini mendeteksi elemen saat masuk ke layar, lalu memberikan class 'active'
    // yang memicu animasi CSS (fade-in-up)
    
    const observerOptions = {
        root: document.querySelector('.snap-container'),
        threshold: 0.2 // Elemen terlihat 20% baru animasi jalan
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const reveals = entry.target.querySelectorAll('.reveal');
                reveals.forEach((el, index) => {
                    // Tambahkan sedikit delay berurutan agar elemen muncul satu per satu
                    setTimeout(() => {
                        el.classList.add('active');
                    }, index * 150); 
                });
            }
        });
    }, observerOptions);

    // Pasang observer ke setiap section
    document.querySelectorAll('.snap-section').forEach(section => {
        observer.observe(section);
    });

</script>

</body>
</html>