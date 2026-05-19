<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-black uppercase tracking-wider">
            {{ __('Dashboard Utama') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#FFF4E0] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-[#4ADE80] border-4 border-black shadow-[8px_8px_0_0_rgba(0,0,0,1)] p-8 mb-8 flex flex-col md:flex-row items-center justify-between">
                <div>
                    <h3 class="text-3xl font-black text-black uppercase mb-2">Selamat Datang, {{ auth()->user()->name }}! 👋</h3>
                    <p class="text-black font-bold text-lg">Kamu masuk dengan hak akses sebagai <span class="bg-white px-2 py-1 border-2 border-black uppercase">{{ auth()->user()->role }}</span>.</p>
                </div>
                <div class="mt-6 md:mt-0">
                    <a href="/mahasiswa" class="inline-block bg-[#FACC15] text-black font-black text-xl px-8 py-4 border-4 border-black shadow-[6px_6px_0_0_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[4px_4px_0_0_rgba(0,0,0,1)] transition-all">
                        KELOLA DATA MAHASISWA &rarr;
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                
                <div class="bg-[#A78BFA] border-4 border-black shadow-[8px_8px_0_0_rgba(0,0,0,1)] p-8">
                    <h4 class="text-2xl font-black text-black uppercase border-b-4 border-black pb-2 mb-4">Pengumuman Sistem</h4>
                    <p class="font-bold text-black text-lg">
                        Tema desain Neubrutalism telah berhasil diaktifkan. Harap berhati-hati saat menambah atau menghapus data akademik. Semua perubahan akan langsung tersimpan di database.
                    </p>
                </div>

                <div class="bg-[#F87171] border-4 border-black shadow-[8px_8px_0_0_rgba(0,0,0,1)] p-8">
                    <h4 class="text-2xl font-black text-black uppercase border-b-4 border-black pb-2 mb-4">Pintasan Cepat</h4>
                    <ul class="space-y-4 font-bold text-black text-lg">
                        <li>
                            <a href="/profile" class="hover:bg-black hover:text-white transition-colors bg-white px-4 py-2 border-4 border-black shadow-[4px_4px_0_0_rgba(0,0,0,1)] inline-block uppercase w-full sm:w-auto text-center">
                                Edit Profil Saya
                            </a>
                        </li>
                        @if(auth()->user()->role === 'admin')
                        <li>
                            <a href="/mahasiswa/create" class="hover:bg-black hover:text-white transition-colors bg-white px-4 py-2 border-4 border-black shadow-[4px_4px_0_0_rgba(0,0,0,1)] inline-block uppercase w-full sm:w-auto text-center">
                                + Tambah Mahasiswa
                            </a>
                        </li>
                        @endif
                    </ul>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>