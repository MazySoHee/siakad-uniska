<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-black uppercase tracking-wider">
            {{ __('Kelola Data Mahasiswa') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-[#FFF4E0] min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-6 bg-[#4ADE80] text-black font-bold p-4 border-4 border-black shadow-[6px_6px_0_0_rgba(0,0,0,1)]">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex gap-4">
                    @if(auth()->user()->role === 'admin')
                        <a href="/mahasiswa/create" class="bg-[#FACC15] text-black font-black px-6 py-3 border-4 border-black shadow-[6px_6px_0_0_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[4px_4px_0_0_rgba(0,0,0,1)] transition-all">
                            + TAMBAH DATA
                        </a>
                        <a href="/mahasiswa/cetak-pdf" class="bg-[#F87171] text-black font-black px-6 py-3 border-4 border-black shadow-[6px_6px_0_0_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[4px_4px_0_0_rgba(0,0,0,1)] transition-all">
                            📄 CETAK PDF
                        </a>
                    @endif
                </div>

                <form action="/mahasiswa" method="GET" class="flex w-full md:w-auto">
                    <input type="text" name="cari" placeholder="Cari NIM / Nama..." value="{{ request('cari') }}" class="w-full md:w-64 border-4 border-black border-r-0 px-4 py-2 font-bold focus:ring-0 focus:bg-[#E0E7FF] placeholder-black">
                    <button type="submit" class="bg-[#3B82F6] text-white font-black border-4 border-black px-6 py-2 shadow-[4px_4px_0_0_rgba(0,0,0,1)] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0_0_rgba(0,0,0,1)] transition-all">
                        CARI
                    </button>
                </form>
            </div>

            <div class="bg-white border-4 border-black shadow-[8px_8px_0_0_rgba(0,0,0,1)] overflow-x-auto">
                <table class="min-w-full text-black font-bold border-collapse">
                    <thead class="bg-[#FF90E8] border-b-4 border-black">
                        <tr>
                            <th class="py-4 px-6 border-r-4 border-black text-left uppercase">No</th>
                            <th class="py-4 px-6 border-r-4 border-black text-left uppercase">NIM</th>
                            <th class="py-4 px-6 border-r-4 border-black text-left uppercase">Nama</th>
                            <th class="py-4 px-6 border-r-4 border-black text-left uppercase">Prodi</th>
                            <th class="py-4 px-6 border-r-4 border-black text-left uppercase">Semester</th>
                            <th class="py-4 px-6 border-r-4 border-black text-left uppercase">Foto</th>
                            @if(auth()->user()->role === 'admin')
                                <th class="py-4 px-6 text-center uppercase">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data_mahasiswa as $index => $mhs)
                        <tr class="border-b-4 border-black hover:bg-[#F3F4F6] transition-colors">
                            <td class="py-4 px-6 border-r-4 border-black">{{ $index + $data_mahasiswa->firstItem() }}</td>
                            <td class="py-4 px-6 border-r-4 border-black">{{ $mhs->nim }}</td>
                            <td class="py-4 px-6 border-r-4 border-black">{{ $mhs->nama }}</td>
                            <td class="py-4 px-6 border-r-4 border-black">{{ $mhs->prodi->nama_prodi ?? 'Belum Pilih' }}</td>
                            <td class="py-4 px-6 border-r-4 border-black">{{ $mhs->semester }}</td>
                            <td class="py-4 px-6 border-r-4 border-black">
                                @if($mhs->foto)
                                    <img src="{{ asset('storage/fotos_mahasiswa/'.$mhs->foto) }}" alt="foto" class="w-16 h-16 object-cover border-4 border-black shadow-[4px_4px_0_0_rgba(0,0,0,1)]">
                                @else
                                    <span class="bg-gray-200 px-2 py-1 border-2 border-black">No Photo</span>
                                @endif
                            </td>
                            @if(auth()->user()->role === 'admin')
                            <td class="py-4 px-6 text-center space-x-2">
                                <a href="/mahasiswa/{{ $mhs->id }}/edit" class="inline-block bg-[#60A5FA] text-black border-4 border-black shadow-[4px_4px_0_0_rgba(0,0,0,1)] px-4 py-2 hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0_0_rgba(0,0,0,1)] transition-all">EDIT</a>
                                
                                <form action="/mahasiswa/{{ $mhs->id }}" method="POST" style="display:inline;" onsubmit="return confirm('HAPUS DATA INI?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-[#F87171] text-black border-4 border-black shadow-[4px_4px_0_0_rgba(0,0,0,1)] px-4 py-2 hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[2px_2px_0_0_rgba(0,0,0,1)] transition-all">HAPUS</button>
                                </form>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-8 font-bold text-black">
                {{ $data_mahasiswa->withQueryString()->links() }}
            </div>

        </div>
    </div>
</x-app-layout>