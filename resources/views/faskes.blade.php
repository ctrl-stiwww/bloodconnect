<x-app-layout>
    <div class="min-h-screen bg-slate-50 pb-12">
        <div class="bg-white border-b border-slate-200">
            <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row justify-between items-center gap-4">
                <div>
                    <h1 class="text-3xl font-black text-slate-800 tracking-tighter italic">Faskes<span class="text-red-600">Panel</span></h1>
                    <p class="text-slate-400 font-bold text-sm">{{ Auth::user()->name }} • ID: FSK-0{{ Auth::user()->id }}</p>
                </div>
                <button onclick="openModal()" class="w-full md:w-auto bg-red-600 hover:bg-red-700 text-white font-black py-4 px-8 rounded-2xl shadow-xl shadow-red-200 transition-all transform hover:-translate-y-1 flex items-center justify-center gap-3 uppercase tracking-widest text-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"></path></svg>
                    Siarkan Darurat Darah
                </button>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 mt-10 grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-slate-100">
                    <h3 class="text-xl font-black text-slate-800 mb-6 tracking-tighter flex items-center gap-2">
                        <span class="w-2 h-6 bg-red-600 rounded-full"></span>
                        Update Stok Darah
                    </h3>
                    
                    <div class="grid grid-cols-2 gap-4">
                        @foreach(['A', 'B', 'AB', 'O'] as $type)
                        <div class="bg-slate-50 p-4 rounded-3xl border border-slate-100 group hover:border-red-200 transition-all">
                            <label class="block text-[10px] font-black text-slate-400 uppercase mb-2">Golongan {{ $type }}</label>
                            <div class="flex items-center gap-2">
                                <input type="number" value="{{ rand(5, 50) }}" class="w-full bg-transparent border-none text-2xl font-black text-slate-800 p-0 focus:ring-0">
                                <span class="text-xs font-bold text-slate-400">Kntg</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <button class="w-full mt-6 py-4 bg-slate-900 text-white font-black rounded-2xl hover:bg-slate-800 transition">
                        Simpan Perubahan Stok
                    </button>
                </div>
            </div>

            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-[2.5rem] shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-8 border-b border-slate-50">
                        <h3 class="text-xl font-black text-slate-800 tracking-tighter">Monitoring Permintaan Aktif</h3>
                    </div>
                    
                    <div class="p-8">
                        <div class="bg-red-50 border border-red-100 rounded-3xl p-6 relative overflow-hidden">
                            <div class="flex justify-between items-start relative z-10">
                                <div>
                                    <span class="bg-red-600 text-white text-[10px] font-black px-3 py-1 rounded-full uppercase tracking-widest">Urgent: Darah A+</span>
                                    <h4 class="text-2xl font-black text-slate-800 mt-3">Butuh 5 Kantong</h4>
                                    <p class="text-slate-500 font-bold text-sm mt-1">Disiarkan: 12 Menit yang lalu</p>
                                </div>
                                <div class="text-right">
                                    <div class="text-4xl font-black text-red-600">3/5</div>
                                    <p class="text-[10px] font-black text-red-400 uppercase tracking-tighter italic">Pendonor OTW</p>
                                </div>
                            </div>
                            <div class="w-full h-2 bg-red-200 rounded-full mt-6 overflow-hidden">
                                <div class="bg-red-600 h-full w-[60%]"></div>
                            </div>
                        </div>

                        <div class="mt-8">
                            <h5 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Pendonor Menuju Lokasi</h5>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-4 bg-white border border-slate-100 rounded-2xl shadow-sm">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center font-black text-slate-600 text-xs italic">AN</div>
                                        <div>
                                            <p class="text-sm font-black text-slate-800">Andika Pratama</p>
                                            <p class="text-[10px] text-green-500 font-bold italic">Terverifikasi • Jarak 1.2 KM</p>
                                        </div>
                                    </div>
                                    <button class="bg-slate-100 text-slate-400 p-2 rounded-xl hover:text-red-600">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8h2a2 2 0 012 2v6a2 2 0 01-2 2h-2v4l-4-4H9a1.994 1.994 0 01-1.414-.586m0 0L11 14h4a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2v4l.586-.586z"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="broadcastModal" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-[2.5rem] shadow-2xl overflow-hidden animate-fade-in">
            <div class="p-8">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-black text-slate-800 tracking-tighter italic">Buat Broadcast<span class="text-red-600">!</span></h3>
                    <button onclick="closeModal()" class="text-slate-400 hover:text-slate-600 transition-colors">✕</button>
                </div>
                <form class="space-y-6">
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Golongan Darah</label>
                        <select class="w-full px-5 py-4 rounded-2xl border-none bg-slate-50 focus:ring-4 focus:ring-red-100 font-bold transition-all">
                            <option>A</option>
                            <option>B</option>
                            <option>AB</option>
                            <option>O</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Jumlah Kantong</label>
                        <input type="number" placeholder="Contoh: 5" class="w-full px-5 py-4 rounded-2xl border-none bg-slate-50 focus:ring-4 focus:ring-red-100 font-bold transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-black uppercase tracking-widest text-slate-400 mb-2">Pesan Tambahan (Opsional)</label>
                        <textarea class="w-full px-5 py-4 rounded-2xl border-none bg-slate-50 focus:ring-4 focus:ring-red-100 font-bold transition-all" placeholder="Misal: Dibutuhkan untuk operasi mendadak..."></textarea>
                    </div>
                    <button type="button" class="w-full bg-red-600 text-white font-black py-5 rounded-2xl shadow-xl shadow-red-100 uppercase tracking-widest text-sm hover:bg-red-700 transition">
                        Luncurkan Broadcast Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openModal() { document.getElementById('broadcastModal').classList.remove('hidden'); }
        function closeModal() { document.getElementById('broadcastModal').classList.add('hidden'); }
    </script>
</x-app-layout>