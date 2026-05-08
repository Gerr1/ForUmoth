<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Birthday Card For My Love ❤️</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; overflow-x: hidden; background-color: #fff; }
        .font-romantic { font-family: 'Dancing Script', cursive; }
        .font-elegant { font-family: 'Playfair Display', serif; }
        
        .bg-motif {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M30 5c3.22-4.012 8-4.012 11 0l11 11-11 11-11-11-11 11-11-11 11-11c3-4.012 7.78-4.012 11 0z' fill='%23ff0000' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .heart {
            position: absolute; color: rgba(255, 77, 109, 0.3); font-size: 20px;
            pointer-events: none; animation: move linear infinite; z-index: 0;
        }
        @keyframes move {
            0% { transform: translateY(100vh) rotate(0deg); opacity: 1; }
            100% { transform: translateY(-10vh) rotate(360deg); opacity: 0; }
        }

        .video-container { position: relative; width: 100%; height: 100%; overflow: hidden; border-radius: 1rem; background: #fdf2f4; }
        .video-container video { width: 100%; height: 100%; object-fit: cover; }

        @keyframes float { 0%, 100% { transform: translateY(0px); } 50% { transform: translateY(-20px); } }
        .animate-float { animation: float 4s ease-in-out infinite; }

        /* Style Tombol Musik */
        .music-btn {
            position: fixed; bottom: 20px; right: 20px; z-index: 50;
            background: white; padding: 12px; border-radius: 50%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); cursor: pointer;
            border: 1px solid #ffeef2; transition: all 0.3s;
        }
        .music-btn:hover { transform: scale(1.1); }
    </style>

    <script>
        tailwind.config = {
            theme: { extend: { colors: { romantic: { 50: '#fff5f7', 100: '#ffeef2', 200: '#ffdce5', 300: '#ffb3c1', 400: '#ff85a1', 500: '#ff4d6d', 600: '#c9184a', }, } } }
        }
    </script>
</head>
<body class="bg-motif relative" x-data="{ started: false }">

    <!-- Audio Tag with Auto-Play Fallback -->
    <audio id="bgMusic" loop>
        <source src="{{ asset('audio/birthday/Ed Sheeran - Perfect.mp3') }}" type="audio/mpeg">
    </audio>

    <!-- Start Overlay (Required for Audio Auto-play) -->
    <div x-show="!started" 
         class="fixed inset-0 z-[100] bg-white flex flex-col items-center justify-center text-center p-6"
         x-transition:leave="transition ease-in duration-700"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0">
        
        <div class="space-y-8" data-aos="zoom-in">
            <div class="text-8xl animate-float">✉️</div>
            <h2 class="text-3xl font-elegant text-gray-800">Ada pesan spesial untukmu...</h2>
            <button @click="started = true; toggleMusic();" 
                    class="px-10 py-4 bg-romantic-500 text-white rounded-full font-semibold shadow-lg hover:bg-romantic-600 hover:scale-105 transition-all duration-300">
                Buka Pesan ❤️
            </button>
        </div>
    </div>

    <!-- Floating Music Button -->
    <div class="music-btn" onclick="toggleMusic()" id="musicBtn" x-show="started" x-transition>
        <span id="musicIcon" class="text-xl">🎵</span>
    </div>

    <div id="heart-container"></div>

    <section class="relative min-h-screen flex flex-col items-center justify-center text-center px-4 overflow-hidden">
        <div data-aos="zoom-in" data-aos-duration="2000" class="space-y-6 z-10">
            <h2 class="text-romantic-400 text-xl md:text-2xl font-semibold tracking-widest uppercase">To My Dearest</h2>
            <h1 class="text-6xl md:text-9xl font-romantic text-romantic-600 animate-float">Happy 22nd!</h1>
            <div class="h-1 w-24 bg-romantic-300 mx-auto rounded-full"></div>
            <p class="text-gray-500 max-w-md mx-auto italic font-elegant text-lg leading-relaxed">
                "Dunia mungkin hanya melihatmu sebagai satu orang, tapi bagiku, kamu adalah duniaku."
            </p>
            <div class="pt-12">
                <a href="#cards" class="inline-block p-4 rounded-full bg-white shadow-lg border border-romantic-100 text-romantic-500 hover:scale-110 transition-transform duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                    </svg>
                </a>
            </div>
        </div>
    </section>

    <section id="cards" class="max-w-5xl mx-auto py-20 px-6 space-y-40 relative z-10">
        
        <div data-aos="fade-up" class="flex flex-col md:flex-row items-center gap-12">
            <div class="w-full md:w-1/2 aspect-[3/4] video-container shadow-2xl">
                <video autoplay muted loop playsinline>
                    <source src="{{ asset('videos/birthday/video1.mp4') }}" type="video/mp4">
                    <!-- Fallback to placeholder if not found -->
                    <source src="https://assets.mixkit.co/videos/preview/mixkit-girl-blowing-out-birthday-candles-4355-large.mp4" type="video/mp4">
                </video>
            </div>
            <div class="w-full md:w-1/2 space-y-6">
                <span class="text-romantic-300 font-bold uppercase tracking-[0.3em] text-sm">Chapter I: The Beginning</span>
                <h3 class="text-4xl font-elegant font-bold text-gray-800">Awal Segalanya</h3>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Gerry masih ingat betul bagaimana rasanya pertama kali menyadari bahwa kehadiran kamu bukan sekadar kebetulan. Ada sesuatu dalam binar matamu yang seolah berbisik bahwa semuanya akan baik-baik saja. Kamu adalah bab pertama yang tidak akan pernah selesai kubaca.
                </p>
                <div class="h-px w-20 bg-romantic-200"></div>
            </div>
        </div>

        <div data-aos="fade-up" class="flex flex-col md:flex-row-reverse items-center gap-12">
            <div class="w-full md:w-1/2 aspect-[3/4] video-container shadow-2xl">
                <video autoplay muted loop playsinline>
                    <source src="{{ asset('videos/birthday/video2.mp4') }}" type="video/mp4">
                    <source src="https://assets.mixkit.co/videos/preview/mixkit-young-couple-in-love-running-on-the-beach-at-sunset-10515-large.mp4" type="video/mp4">
                </video>
            </div>
            <div class="w-full md:w-1/2 space-y-6 text-right flex flex-col items-end">
                <span class="text-romantic-300 font-bold uppercase tracking-[0.3em] text-sm">Chapter II: The Journey</span>
                <h3 class="text-4xl font-elegant font-bold text-gray-800">Perjalanan Bersama</h3>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Menjadi dewasa itu tidak mudah, namun caramu bangkit setiap kali jatuh membuatku bangga. Di usia yang ke-22 ini, gerry ingin kita terus melangkah bersama, saling menggenggam, dan menghadapi riuhnya dunia tanpa rasa takut.
                </p>
                <div class="h-px w-20 bg-romantic-200 text-right"></div>
            </div>
        </div>

        <div data-aos="fade-up" class="flex flex-col md:flex-row items-center gap-12">
            <div class="w-full md:w-1/2 aspect-[3/4] video-container shadow-2xl">
                <video autoplay muted loop playsinline>
                    <source src="{{ asset('videos/birthday/video3.mp4') }}" type="video/mp4">
                    <source src="https://assets.mixkit.co/videos/preview/mixkit-romantic-couple-strolling-through-a-lush-garden-42666-large.mp4" type="video/mp4">
                </video>
            </div>
            <div class="w-full md:w-1/2 space-y-6">
                <span class="text-romantic-300 font-bold uppercase tracking-[0.3em] text-sm">Chapter III: The Home</span>
                <h3 class="text-4xl font-elegant font-bold text-gray-800">Tempatku Pulang</h3>
                <p class="text-gray-600 leading-relaxed text-lg">
                    Terima kasih sudah memberikan warna baru di hidupku. Jangan pernah merasa sendiri lagi, ya? Karena di mana pun kamu berada, hatiku akan selalu ada di sana bersamamu. Kamu adalah rumah, sejauh apa pun gerry melangkah.
                </p>
                <div class="h-px w-20 bg-romantic-200"></div>
            </div>
        </div>

    </section>

    <section class="min-h-screen flex flex-col items-center justify-center bg-romantic-100/20 px-6 py-20 relative overflow-hidden">
        <div class="max-w-4xl w-full bg-white/90 backdrop-blur-md p-12 md:p-20 rounded-[4rem] shadow-2xl border border-white text-center space-y-10 relative" data-aos="zoom-in">
            <div class="absolute -top-10 left-1/2 -translate-x-1/2 text-7xl">💐</div>
            
            <h2 class="text-4xl md:text-5xl font-elegant font-bold text-gray-900 italic">Selamat Ulang Tahun ke-22, Sayangku.</h2>
            
            <div class="space-y-6 text-xl text-gray-700 leading-loose font-light">
                <p>Semoga bertambahnya usia kamu, kamu menjadi orang yang <span class="text-romantic-500 font-bold">semakin kuat, semakin bahagia,</span> dan selalu dikelilingi hal-hal baik.</p>
                <p>Terimakasih sudah hadir di hidup Gerry dan memberikan warna baru buat Gerry ya sayang. Jangan pernah merasa sendiri lagi untuk kedepannya, karena kamu dikelilingi oleh orang-orang yang sangat menyayangimu.</p>
                <p class="italic text-gray-500">Selalu bersyukur ya sayang, karena setiap harimu adalah anugerah bagi kami semua.</p>
            </div>

            <div class="pt-8 border-t border-romantic-100">
                <p class="font-romantic text-5xl md:text-6xl text-romantic-600">Happy Birthday, UMOTHH🤍</p>
                <p class="mt-4 text-gray-400 tracking-widest">— Forever Yours, Gerry</p>
            </div>

            <div class="flex justify-center space-x-4 pt-6">
                <span class="text-romantic-500 animate-pulse text-3xl">❤️</span>
                <span class="text-romantic-400 animate-pulse delay-150 text-3xl">❤️</span>
                <span class="text-romantic-300 animate-pulse delay-300 text-3xl">❤️</span>
            </div>
        </div>
    </section>

    <footer class="py-16 text-center text-gray-400 text-sm">
        <p class="tracking-[0.5em] uppercase font-light">With Infinite Love &bull; Gerry 2026</p>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 1500, once: false });

        // Logika Musik
        const audio = document.getElementById('bgMusic');
        const musicIcon = document.getElementById('musicIcon');
        let isPlaying = false;

        function toggleMusic() {
            if (isPlaying) {
                audio.pause();
                musicIcon.innerText = "🎵";
            } else {
                audio.play().catch(e => console.log("Autoplay blocked, waiting for interaction"));
                musicIcon.innerText = "⏸️";
            }
            isPlaying = !isPlaying;
        }

        // Efek Hati
        function createHeart() {
            const container = document.getElementById('heart-container');
            const heart = document.createElement('div');
            heart.classList.add('heart');
            heart.innerHTML = '❤️';
            heart.style.left = Math.random() * 100 + 'vw';
            heart.style.animationDuration = Math.random() * 3 + 3 + 's';
            heart.style.opacity = Math.random() * 0.4;
            container.appendChild(heart);
            setTimeout(() => { heart.remove(); }, 6000);
        }
        setInterval(createHeart, 500);
    </script>
</body>
</html>