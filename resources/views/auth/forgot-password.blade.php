<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Sandi - SIAKAD</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF4E0] min-h-screen flex items-center justify-center p-6 font-sans">
    <div class="max-w-md w-full bg-[#FACC15] border-4 border-black shadow-[12px_12px_0_0_rgba(0,0,0,1)] p-8">
        <h2 class="text-3xl font-black text-black mb-4 uppercase border-b-4 border-black pb-2 text-center">
            Lupa Sandi?
        </h2>
        
        <div class="mb-4 text-black font-bold">
            {{ __('Tidak masalah. Beri tahu kami alamat email Anda dan kami akan mengirimkan tautan reset kata sandi.') }}
        </div>

        <x-auth-session-status class="mb-4 font-bold text-black" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
            @csrf

            <div>
                <label for="email" class="block text-black font-black uppercase text-lg mb-2">Email Akun</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full border-4 border-black px-4 py-3 font-bold focus:ring-0 focus:bg-white bg-[#F3F4F6]">
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-white bg-black px-2 py-1 font-bold inline-block" />
            </div>

            <div class="flex items-center justify-end pt-4 border-t-4 border-black mt-6">
                <button type="submit" class="bg-[#3B82F6] text-white font-black text-lg px-6 py-3 border-4 border-black shadow-[6px_6px_0_0_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[4px_4px_0_0_rgba(0,0,0,1)] transition-all">
                    KIRIM LINK
                </button>
            </div>
        </form>
    </div>
</body>
</html>