<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>InstiShape — IoT BMI Monitor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white antialiased overflow-x-hidden">

    <div class="min-h-screen flex flex-col">

        {{-- Navbar --}}
        <nav class="border-b border-gray-100">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-emerald-600 flex items-center justify-center">
                        <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </div>
                    <span class="font-bold text-gray-900 text-sm tracking-tight">InstiShape</span>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 hover:text-gray-900 transition-colors">Masuk</a>
                    <a href="{{ route('register') }}" class="text-sm font-semibold px-4 py-2 rounded-xl bg-emerald-600 text-white hover:bg-emerald-700 transition-colors">Daftar</a>
                </div>
            </div>
        </nav>

        {{-- Hero --}}
        <main class="flex-1 flex items-center py-10 sm:py-12">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 w-full grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-16 items-center">

                {{-- Left: Copy --}}
                <div class="text-center md:text-left">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 border border-emerald-100 px-3 py-1.5 rounded-full mb-5">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        IoT Real-time BMI Monitoring
                    </span>
                    <h1 class="text-3xl sm:text-4xl md:text-5xl font-black text-gray-900 leading-tight tracking-tight mb-4">
                        Pantau Kesehatan<br>
                        <span class="text-emerald-600">Tubuhmu</span><br>
                        Setiap Hari
                    </h1>
                    <p class="text-sm sm:text-base text-gray-500 leading-relaxed mb-7 max-w-md mx-auto md:mx-0">
                        InstiShape menghubungkan perangkat IoT dengan pemantauan BMI secara real-time.
                        Dapatkan rekomendasi gizi dan pantau perkembangan kesehatanmu.
                    </p>
                    <div class="flex items-center gap-3 justify-center md:justify-start">
                        <a href="{{ route('register') }}" class="px-5 py-2.5 sm:px-6 sm:py-3 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-100">
                            Mulai Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="px-5 py-2.5 sm:px-6 sm:py-3 rounded-xl border border-gray-200 text-gray-700 font-semibold text-sm hover:bg-gray-50 transition-colors">
                            Masuk ke Akun
                        </a>
                    </div>
                </div>

                {{-- Right: BMI Calculator --}}
                <div class="bg-gray-50 border border-gray-200 rounded-3xl p-5 sm:p-8">
                    <div class="mb-5">
                        <h2 class="text-lg sm:text-xl font-black text-gray-900">Kalkulator BMI</h2>
                        <p class="text-sm text-gray-400 mt-1">Hitung Body Mass Index kamu sekarang</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 mb-4">
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Berat Badan</label>
                            <div class="relative">
                                <input type="number" id="berat" placeholder="70" min="1" max="300"
                                    class="w-full px-3 sm:px-4 py-3 pr-10 sm:pr-12 rounded-xl border border-gray-200 bg-white text-gray-900 font-semibold text-base sm:text-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs sm:text-sm text-gray-400 font-medium">kg</span>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1.5">Tinggi Badan</label>
                            <div class="relative">
                                <input type="number" id="tinggi" placeholder="170" min="1" max="300"
                                    class="w-full px-3 sm:px-4 py-3 pr-10 sm:pr-12 rounded-xl border border-gray-200 bg-white text-gray-900 font-semibold text-base sm:text-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs sm:text-sm text-gray-400 font-medium">cm</span>
                            </div>
                        </div>
                    </div>

                    <button onclick="hitungBMI()"
                        class="w-full py-3 rounded-xl bg-emerald-600 text-white font-semibold text-sm hover:bg-emerald-700 transition-colors mb-5">
                        Hitung BMI
                    </button>

                    {{-- Result --}}
                    <div id="bmi-result" class="hidden">
                        <div class="h-px bg-gray-200 mb-5"></div>
                        <div class="flex items-end justify-between mb-5">
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Hasil BMI</p>
                                <p id="bmi-value" class="text-4xl sm:text-5xl font-black text-gray-900 leading-none"></p>
                            </div>
                            <div id="bmi-badge" class="px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl text-sm font-bold"></div>
                        </div>

                        {{-- Bar --}}
                        <div class="mb-4">
                            <div class="relative h-2.5 rounded-full overflow-hidden" style="background: linear-gradient(to right, #93c5fd, #34d399, #fbbf24, #f87171)">
                                <div id="bmi-indicator" class="absolute top-1/2 -translate-y-1/2 w-4 h-4 rounded-full bg-white border-2 border-gray-800 shadow-md transition-all duration-500" style="left:0%"></div>
                            </div>
                            <div class="flex justify-between text-xs text-gray-400 mt-1.5">
                                <span class="hidden sm:inline">Kurus &lt;18.5</span>
                                <span class="sm:hidden">&lt;18.5</span>
                                <span class="hidden sm:inline">Normal 18.5–25</span>
                                <span class="sm:hidden">18.5–25</span>
                                <span class="hidden sm:inline">Gemuk 25–30</span>
                                <span class="sm:hidden">25–30</span>
                                <span class="hidden sm:inline">Obesitas 30+</span>
                                <span class="sm:hidden">30+</span>
                            </div>
                        </div>

                        <p id="bmi-desc" class="text-xs text-gray-500 leading-relaxed p-3 sm:p-3.5 rounded-xl bg-white border border-gray-100"></p>
                    </div>
                </div>

            </div>
        </main>

        {{-- Footer --}}
        <footer class="border-t border-gray-100">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 py-3 sm:h-12 flex flex-col sm:flex-row items-center justify-between gap-1 sm:gap-0">
                <p class="text-xs text-gray-400">&copy; {{ now()->year }} InstiShape — IoT BMI Monitor System</p>
                <p class="text-xs text-gray-400">BMI adalah estimasi umum, bukan diagnosis medis.</p>
            </div>
        </footer>

    </div>

<script>
function hitungBMI() {
    const berat = parseFloat(document.getElementById('berat').value);
    const tinggi = parseFloat(document.getElementById('tinggi').value);

    if (!berat || !tinggi || berat <= 0 || tinggi <= 0) {
        alert('Masukkan berat dan tinggi badan yang valid.');
        return;
    }

    const bmi = berat / Math.pow(tinggi / 100, 2);
    const bmiRounded = Math.round(bmi * 10) / 10;

    let status, badgeClass, desc, pct;

    if (bmi < 18.5) {
        status = 'Kurus';
        badgeClass = 'bg-blue-100 text-blue-700';
        desc = 'BMI kamu di bawah normal. Tingkatkan asupan kalori dan protein, serta konsultasi dengan ahli gizi.';
        pct = Math.max(2, (bmi / 18.5) * 25);
    } else if (bmi < 25) {
        status = 'Normal';
        badgeClass = 'bg-emerald-100 text-emerald-700';
        desc = 'BMI kamu berada di rentang ideal. Pertahankan pola makan sehat dan aktivitas fisik rutin.';
        pct = 25 + ((bmi - 18.5) / 6.5) * 25;
    } else if (bmi < 30) {
        status = 'Gemuk';
        badgeClass = 'bg-yellow-100 text-yellow-700';
        desc = 'BMI sedikit di atas normal. Kurangi kalori berlebih dan tingkatkan aktivitas fisik secara bertahap.';
        pct = 50 + ((bmi - 25) / 5) * 25;
    } else {
        status = 'Obesitas';
        badgeClass = 'bg-red-100 text-red-700';
        desc = 'BMI menunjukkan kondisi obesitas. Konsultasikan dengan dokter untuk program penurunan berat badan yang aman.';
        pct = Math.min(97, 75 + ((bmi - 30) / 10) * 22);
    }

    document.getElementById('bmi-value').textContent = bmiRounded;
    document.getElementById('bmi-badge').textContent = status;
    document.getElementById('bmi-badge').className = 'px-3 py-1.5 sm:px-4 sm:py-2 rounded-xl text-sm font-bold ' + badgeClass;
    document.getElementById('bmi-desc').textContent = desc;
    document.getElementById('bmi-indicator').style.left = `calc(${pct}% - 8px)`;
    document.getElementById('bmi-result').classList.remove('hidden');
}

document.getElementById('berat').addEventListener('keydown', e => { if (e.key === 'Enter') hitungBMI(); });
document.getElementById('tinggi').addEventListener('keydown', e => { if (e.key === 'Enter') hitungBMI(); });
</script>

</body>
</html>
