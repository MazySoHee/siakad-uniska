<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD UNISKA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF4E0] min-h-screen flex items-center justify-center p-6 font-sans">
    
    <div class="max-w-md w-full bg-[#FF90E8] border-4 border-black shadow-[12px_12px_0_0_rgba(0,0,0,1)] p-8">
        <h2 class="text-4xl font-black text-black mb-6 uppercase border-b-4 border-black pb-4 text-center">
            Mulai Sesi
        </h2>

        <x-auth-session-status class="mb-4 font-bold text-black" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-black font-black uppercase text-lg mb-2">Email Akun</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="w-full border-4 border-black px-4 py-3 font-bold focus:ring-0 focus:bg-white bg-[#F3F4F6]">
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-white bg-black px-2 py-1 font-bold inline-block" />
            </div>

            <div>
                <label for="password" class="block text-black font-black uppercase text-lg mb-2">Kata Sandi</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" class="w-full border-4 border-black px-4 py-3 font-bold focus:ring-0 focus:bg-white bg-[#F3F4F6]">
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-white bg-black px-2 py-1 font-bold inline-block" />
            </div>

            <div class="flex items-center">
                <input id="remember_me" type="checkbox" name="remember" class="border-4 border-black text-[#3B82F6] focus:ring-0 w-6 h-6 rounded-none cursor-pointer">
                <label for="remember_me" class="ml-3 text-black font-bold uppercase cursor-pointer">Ingat Saya</label>
            </div>

            <div class="flex items-center justify-between pt-6 border-t-4 border-black mt-6">
                @if (Route::has('password.request'))
                    <a class="text-black font-bold hover:underline bg-white px-2 py-1 border-2 border-black" href="{{ route('password.request') }}">
                        Lupa Sandi?
                    </a>
                @endif

                <button type="submit" class="bg-[#3B82F6] text-white font-black text-xl px-8 py-3 border-4 border-black shadow-[6px_6px_0_0_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[4px_4px_0_0_rgba(0,0,0,1)] transition-all">
                    MASUK
                </button>
            </div>
        </form>
    </div>

</body>
</html>