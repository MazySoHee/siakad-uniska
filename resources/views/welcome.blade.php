<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIAKAD UNISKA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF4E0] min-h-screen flex items-center justify-center p-6 font-sans">

    <div class="max-w-3xl w-full bg-[#FF90E8] border-4 border-black shadow-[12px_12px_0_0_rgba(0,0,0,1)] p-10 text-center">
        <h1 class="text-5xl font-black text-black mb-6 uppercase tracking-wider border-b-4 border-black pb-4">
            SIAKAD UNISKA
        </h1>
        <p class="text-xl text-black font-bold mb-10">
            Sistem Informasi Akademik dengan gaya Neubrutalism yang super nyentrik.
        </p>

        <div class="flex flex-col sm:flex-row justify-center gap-6">
            @auth
                <a href="{{ url('/mahasiswa') }}" class="inline-block bg-[#3B82F6] text-white font-black text-lg px-8 py-4 border-4 border-black shadow-[6px_6px_0_0_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[4px_4px_0_0_rgba(0,0,0,1)] transition-all">
                    MASUK KE KELOLA DATA &rarr;
                </a>
            @else
                <a href="{{ route('login') }}" class="inline-block bg-[#FACC15] text-black font-black text-lg px-8 py-4 border-4 border-black shadow-[6px_6px_0_0_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[4px_4px_0_0_rgba(0,0,0,1)] transition-all">
                    LOGIN
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="inline-block bg-white text-black font-black text-lg px-8 py-4 border-4 border-black shadow-[6px_6px_0_0_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[4px_4px_0_0_rgba(0,0,0,1)] transition-all">
                        REGISTER
                    </a>
                @endif
            @endauth
        </div>
    </div>

</body>
</html>