<x-app-layout>
    <div class="min-h-screen bg-gray-50 pb-20">
        <div class="bg-red-600 pt-10 pb-20 px-6 rounded-b-[3rem] shadow-xl">
            <div class="max-w-4xl mx-auto flex justify-between items-center text-white">
                <div>
                    <p class="text-red-100 text-sm font-bold uppercase tracking-widest">Selamat Datang,</p>
                    <h1 class="text-3xl font-black tracking-tighter">{{ Auth::user()->name }} 👋</h1>
                </div>
                <div class="bg-white/20 p-3 rounded-2xl backdrop-blur-md border border-white/30 text-center">
                    <p class="text-[10px] uppercase font-black">Golongan Darah</p>
                    <p class="text-2xl font-black">{{ Auth::user()->blood_type ?? '?' }}</p>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-6 -mt-12 space-y-6">
            
            <div class="bg-white rounded-[2.5rem] p-8 shadow-lg border border-gray-100 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-lg font-black text-gray-800 tracking-tighter">Status Kelayakan Donor</h3>
                        <span class="bg-green-100 text-green-600 text-[10px] font-black px-3 py-1 rounded-full uppercase">Siap Mendonor</span>
                    </div>
                    
                    <div class="w-full h-4 bg-gray-100 rounded-full mb-4 overflow-hidden">
                        <div class="bg-red-500 h-full w-full rounded-full animate-pulse"></div>
                    </div>
                    
                    <p class="text-gray-500 text-sm font-medium">
                        Darahmu sudah pulih sepenuhnya. Kamu bisa menyelamatkan nyawa hari ini!
                    </p>
                    
                    <button class="mt-6 w-full py-4 bg-red-600 text-white font-black rounded-2xl shadow-lg shadow-red-100 hover:scale-[1.02] transition-transform">
                        Cek Kesehatan (Smart Assessment)
                    </button>
                </div>
                <div class="absolute -right-10 -bottom-10 w-32 h-32 bg-red-50 rounded-full opacity-50"></div>
            </div>

            <div>
                <div class="flex justify-between items-center mb-4 px-2">
                    <h3 class="text-xl font-black text-gray-800 tracking-tighter">Permintaan Darah Mendesak</h3>
                    <span class="text-red-600 animate-pulse flex items-center gap-1 text-xs font-bold">
                        <span class="w-2 h-2 bg-red-600 rounded-full"></span> Live
                    </span>
                </div>

                <div class="space-y-4">
                    <div class="bg-white rounded-3xl p-6 shadow-md border-l-8 border-red-600 flex items-center justify-between group hover:shadow-xl transition-all">
                        <div class="flex gap-4 items-center">
                            <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center text-red-600 font-black text-xl shadow-inner">
                                A+
                            </div>
                            <div>
                                <h4 class="font-black text-gray-800 tracking-tight">RSUD Dr. Soetomo</h4>
                                <p class="text-xs text-gray-400 font-bold">2.4 KM • 15 Menit yang lalu</p>
                                <p class="text-sm text-red-500 font-black mt-1 italic italic">"Dibutuhkan segera untuk pasien operasi jantung"</p>
                            </div>
                        </div>
                        <button class="bg-gray-900 text-white p-3 rounded-2xl group-hover:bg-red-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </button>
                    </div>

                    <div class="bg-white rounded-3xl p-6 shadow-md border-l-8 border-gray-200 flex items-center justify-between opacity-70">
                        <div class="flex gap-4 items-center">
                            <div class="w-14 h-14 bg-gray-50 rounded-2xl flex items-center justify-center text-gray-400 font-black text-xl">
                                O
                            </div>
                            <div>
                                <h4 class="font-black text-gray-800 tracking-tight">PMI Surabaya</h4>
                                <p class="text-xs text-gray-400 font-bold">5.1 KM • 1 Jam yang lalu</p>
                            </div>
                        </div>
                        <span class="text-[10px] font-black text-gray-300 uppercase italic">Terpenuhi</span>
                    </div>
                </div>
            </div>

            <div class="bg-gray-900 rounded-[2.5rem] p-8 text-white relative overflow-hidden">
                <div class="relative z-10 flex items-center justify-between">
                    <div>
                        <p class="text-red-400 text-[10px] font-black uppercase tracking-widest mb-1">ID Pendonor Digital</p>
                        <h3 class="text-xl font-bold tracking-tight">BC-{{ Auth::user()->id }}{{ date('Y') }}</h3>
                        <p class="text-gray-400 text-xs mt-4">Tunjukkan kartu ini saat tiba di lokasi donor.</p>
                    </div>
                    <div class="bg-white p-2 rounded-2xl">
                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                           <svg class="w-10 h-10 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 4a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1V4zm2 2V5h1v1H5zM3 13a1 1 0 011-1h3a1 1 0 011 1v3a1 1 0 01-1 1H4a1 1 0 01-1-1v-3zm2 2v-1h1v1H5zM13 3a1 1 0 00-1 1v3a1 1 0 001 1h3a1 1 0 001-1V4a1 1 0 00-1-1h-3zm1 2v1h1V5h-1z" clip-rule="evenodd"></path></svg>
                        </div>
                    </div>
                </div>
                <div class="absolute inset-0 opacity-10 bg-[url('https://www.transparenttextures.com/patterns/carbon-fibre.png')]"></div>
            </div>

        </div>

        <div class="fixed bottom-6 left-6 right-6 h-20 bg-white/80 backdrop-blur-2xl rounded-full shadow-2xl border border-white/20 flex items-center justify-around px-8 z-50">
            <button class="text-red-600">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"></path></svg>
            </button>
            <button class="text-gray-300 hover:text-red-400">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"></path></svg>
            </button>
            <div class="relative -top-10">
                <button class="bg-red-600 text-white p-5 rounded-full shadow-xl shadow-red-200 border-4 border-white">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"></path></svg>
                </button>
            </div>
            <button class="text-gray-300 hover:text-red-400">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a4 4 0 10-8 0c0 .34.024.673.07 1h7.86z"></path></svg>
            </button>
            <button class="text-gray-300 hover:text-red-400">
                <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"></path></svg>
            </button>
        </div>
    </div>
</x-app-layout>