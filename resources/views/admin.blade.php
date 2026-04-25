<x-app-layout>
    <div class="flex min-h-screen bg-gray-100">
        <aside class="w-64 bg-white shadow-xl hidden md:block">
            <div class="p-8">
                <h2 class="text-2xl font-black text-red-600 tracking-tighter">BloodConnect</h2>
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Admin Control Panel</p>
            </div>
            <nav class="mt-4 px-4 space-y-2">
                <a href="#" class="flex items-center gap-3 bg-red-50 text-red-600 px-4 py-3 rounded-2xl font-bold">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path><path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path></svg>
                    Dashboard
                </a>
                <a href="#" class="flex items-center gap-3 text-gray-400 hover:bg-gray-50 px-4 py-3 rounded-2xl font-bold transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a4 4 0 10-8 0c0 .34.024.673.07 1h7.86z"></path></svg>
                    Data Pengguna
                </a>
                <a href="#" class="flex items-center gap-3 text-gray-400 hover:bg-gray-50 px-4 py-3 rounded-2xl font-bold transition">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4zm2 2v10h8V4H6z" clip-rule="evenodd"></path></svg>
                    Verifikasi Faskes
                </a>
                <hr class="my-6 border-gray-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 text-red-400 hover:bg-red-50 px-4 py-3 rounded-2xl font-bold transition">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 3a1 1 0 00-1 1v12a1 1 0 102 0V4a1 1 0 00-1-1zm10.293 9.293a1 1 0 001.414 1.414l3-3a1 1 0 000-1.414l-3-3a1 1 0 10-1.414 1.414L14.586 9H7a1 1 0 100 2h7.586l-1.293 1.293z" clip-rule="evenodd"></path></svg>
                        Keluar
                    </button>
                </form>
            </nav>
        </aside>

        <main class="flex-1 p-8 overflow-y-auto">
            <header class="flex justify-between items-center mb-10">
                <div>
                    <h1 class="text-3xl font-black text-gray-800 tracking-tighter">Ringkasan Sistem</h1>
                    <p class="text-gray-400 font-medium italic">Data real-time ekosistem BloodConnect.</p>
                </div>
                <div class="flex items-center gap-4">
                    <span class="bg-white px-4 py-2 rounded-xl shadow-sm border border-gray-100 font-bold text-sm">
                        {{ now()->format('d M Y') }}
                    </span>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 transform hover:scale-105 transition">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Total Donor</p>
                    <h3 class="text-3xl font-black text-gray-800">1,284</h3>
                    <p class="text-green-500 text-xs font-bold mt-2">↑ 12% bulan ini</p>
                </div>
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 transform hover:scale-105 transition">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Faskes Aktif</p>
                    <h3 class="text-3xl font-black text-gray-800">42</h3>
                    <p class="text-blue-500 text-xs font-bold mt-2">Terverifikasi</p>
                </div>
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 transform hover:scale-105 transition">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Permintaan Darah</p>
                    <h3 class="text-3xl font-black text-red-600">18</h3>
                    <p class="text-red-400 text-xs font-bold mt-2 animate-pulse">● Urgent hari ini</p>
                </div>
                <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-gray-100 transform hover:scale-105 transition">
                    <p class="text-xs font-black text-gray-400 uppercase tracking-widest mb-1">Terselamatkan</p>
                    <h3 class="text-3xl font-black text-gray-800">856</h3>
                    <p class="text-gray-400 text-xs font-bold mt-2 italic">Estimasi nyawa</p>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-8 border-b border-gray-50 flex justify-between items-center">
                    <h3 class="text-xl font-black text-gray-800 tracking-tighter">Aktivitas Faskes Terbaru</h3>
                    <button class="text-red-600 font-bold text-sm hover:underline">Lihat Semua</button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-8 py-4 text-xs font-black uppercase text-gray-400">Instansi</th>
                                <th class="px-8 py-4 text-xs font-black uppercase text-gray-400">Aksi</th>
                                <th class="px-8 py-4 text-xs font-black uppercase text-gray-400">Waktu</th>
                                <th class="px-8 py-4 text-xs font-black uppercase text-gray-400">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50 font-bold text-sm text-gray-600">
                            <tr>
                                <td class="px-8 py-6">RSUD Dr. Soetomo</td>
                                <td class="px-8 py-6 italic text-red-500 text-xs font-black">Broadcast Darah A+</td>
                                <td class="px-8 py-6 text-gray-400">2 menit yang lalu</td>
                                <td class="px-8 py-6"><span class="bg-red-100 text-red-600 px-3 py-1 rounded-full text-[10px] uppercase font-black">Urgent</span></td>
                            </tr>
                            <tr>
                                <td class="px-8 py-6">PMI Surabaya</td>
                                <td class="px-8 py-6 italic">Update Stok Darah O</td>
                                <td class="px-8 py-6 text-gray-400">15 menit yang lalu</td>
                                <td class="px-8 py-6"><span class="bg-green-100 text-green-600 px-3 py-1 rounded-full text-[10px] uppercase font-black">Updated</span></td>
                            </tr>
                            <tr>
                                <td class="px-8 py-6">Klinik Sehat Medika</td>
                                <td class="px-8 py-6">Registrasi Akun Faskes</td>
                                <td class="px-8 py-6 text-gray-400">1 jam yang lalu</td>
                                <td class="px-8 py-6"><span class="bg-yellow-100 text-yellow-600 px-3 py-1 rounded-full text-[10px] uppercase font-black">Menunggu Verifikasi</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</x-app-layout>