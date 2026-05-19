<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-black uppercase tracking-wider">
            {{ __('Tambah Data Mahasiswa Baru') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#FFF4E0] min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-[#A78BFA] border-4 border-black shadow-[8px_8px_0_0_rgba(0,0,0,1)] p-8">
                
                <form action="/mahasiswa" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label class="block text-black font-black uppercase text-lg mb-2">NIM</label>
                        <input type="text" name="nim" value="{{ old('nim') }}" class="w-full border-4 border-black px-4 py-3 font-bold focus:ring-0 focus:bg-white bg-[#F3F4F6]">
                        @error('nim') <span class="text-white bg-black px-2 py-1 inline-block mt-2 font-bold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-black font-black uppercase text-lg mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" value="{{ old('nama') }}" class="w-full border-4 border-black px-4 py-3 font-bold focus:ring-0 focus:bg-white bg-[#F3F4F6]">
                        @error('nama') <span class="text-white bg-black px-2 py-1 inline-block mt-2 font-bold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-black font-black uppercase text-lg mb-2">Program Studi</label>
                        <select name="prodi_id" class="w-full border-4 border-black px-4 py-3 font-bold focus:ring-0 focus:bg-white bg-[#F3F4F6]">
                            <option value="">-- Pilih Program Studi --</option>
                            @foreach($list_prodi as $prodi)
                                <option value="{{ $prodi->id }}" {{ old('prodi_id') == $prodi->id ? 'selected' : '' }}>
                                    {{ $prodi->nama_prodi }}
                                </option>
                            @endforeach
                        </select>
                        @error('prodi_id') <span class="text-white bg-black px-2 py-1 inline-block mt-2 font-bold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-black font-black uppercase text-lg mb-2">Semester</label>
                        <input type="number" name="semester" value="{{ old('semester') }}" class="w-full border-4 border-black px-4 py-3 font-bold focus:ring-0 focus:bg-white bg-[#F3F4F6]">
                        @error('semester') <span class="text-white bg-black px-2 py-1 inline-block mt-2 font-bold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-black font-black uppercase text-lg mb-2">Foto Profil</label>
                        <input type="file" name="foto" class="w-full border-4 border-black px-4 py-3 font-bold bg-white focus:ring-0 cursor-pointer">
                        @error('foto') <span class="text-white bg-black px-2 py-1 inline-block mt-2 font-bold">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex gap-4 pt-4 border-t-4 border-black mt-6">
                        <button type="submit" class="flex-1 bg-[#4ADE80] text-black font-black text-xl px-6 py-4 border-4 border-black shadow-[6px_6px_0_0_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[4px_4px_0_0_rgba(0,0,0,1)] transition-all">
                            SIMPAN DATA
                        </button>
                        <a href="/mahasiswa" class="flex-1 text-center bg-white text-black font-black text-xl px-6 py-4 border-4 border-black shadow-[6px_6px_0_0_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[4px_4px_0_0_rgba(0,0,0,1)] transition-all">
                            BATAL
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>