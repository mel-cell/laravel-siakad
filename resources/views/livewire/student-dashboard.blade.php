<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        
        <!-- Welcome Banner -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6 relative">
            <!-- Hiasan background tipis -->
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-blue-100 rounded-full opacity-50 blur-2xl"></div>
            
            <div class="p-6 text-gray-900 relative z-10">
                <div class="flex justify-between items-start">
                    <div>
                        <h3 class="text-2xl font-bold text-gray-800">Halo, {{ Auth::user()->name }}! 👋</h3>
                        <p class="text-gray-500 mt-1">Semangat belajar hari ini!</p>
                    </div>
                    <div class="bg-blue-600 text-white px-4 py-1 rounded-full text-xs font-bold shadow-md">
                        Siswa Aktif
                    </div>
                </div>

                @if($student)
                    <!-- Stats Bar Sederhana -->
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- Card Info Profil -->
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="text-xs font-bold text-gray-400 uppercase tracking-wider">Identitas</div>
                            <div class="font-semibold text-gray-800 mt-1">{{ $student->nis }}</div>
                            <div class="text-sm text-gray-500">{{ $student->department }} - {{ $student->class_group }}</div>
                        </div>

                        <!-- Card Statistik Akademik -->
                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 flex items-center justify-between">
                            <div>
                                <div class="text-xs font-bold text-blue-400 uppercase tracking-wider">Rata-rata Nilai</div>
                                <div class="text-2xl font-bold text-blue-700">{{ $rataRata }}</div>
                            </div>
                            <div class="p-2 bg-blue-200 rounded-full text-blue-600">
                                📊
                            </div>
                        </div>

                        <!-- Card Total SKS -->
                        <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-4 flex items-center justify-between">
                            <div>
                                <div class="text-xs font-bold text-indigo-400 uppercase tracking-wider">Total SKS / Mapel</div>
                                <div class="text-2xl font-bold text-indigo-700">{{ $totalSks }} <span class="text-sm text-indigo-400 font-normal">SKS</span></div>
                                <div class="text-xs text-indigo-500">{{ $totalMapel }} Mapel Diambil</div>
                            </div>
                            <div class="p-2 bg-indigo-200 rounded-full text-indigo-600">
                                📚
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mt-4 bg-red-50 text-red-600 p-3 rounded border border-red-200">
                        ⚠️ Akun kamu belum terhubung dengan data Siswa. Hubungi Admin/TU.
                    </div>
                @endif
            </div>
        </div>

        <!-- Upcoming Schedules -->
        @if($upcomingSchedules && $upcomingSchedules->count() > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Jadwal Mendatang</h3>
                    <div class="space-y-3">
                        @foreach($upcomingSchedules as $schedule)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">{{ $schedule->course->name }}</p>
                                    <p class="text-sm text-gray-600">{{ $schedule->day }} - {{ $schedule->start_time }} - {{ $schedule->end_time }}</p>
                                </div>
                                <div class="text-sm text-gray-500">{{ $schedule->semester->name }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <!-- Grid Menu Utama -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Card Menu KRS -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition duration-300 border-l-4 border-indigo-500 group cursor-pointer" onclick="window.location='{{ route('krs') }}'">
                <div class="p-6 flex items-center">
                    <div class="p-4 rounded-full bg-indigo-50 text-indigo-600 mr-5 group-hover:bg-indigo-600 group-hover:text-white transition duration-300">
                        <!-- Icon Buku -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-gray-800 group-hover:text-indigo-600 transition">Isi KRS Online</h4>
                        <p class="text-sm text-gray-500 mt-1">Pilih jadwal mata pelajaran semester ini.</p>
                    </div>
                </div>
            </div>

            <!-- Card Menu KHS (Nilai) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg hover:shadow-lg transition duration-300 border-l-4 border-green-500 group cursor-pointer" onclick="window.location='{{ route('khs') }}'">
                <div class="p-6 flex items-center">
                    <div class="p-4 rounded-full bg-green-50 text-green-600 mr-5 group-hover:bg-green-600 group-hover:text-white transition duration-300">
                        <!-- Icon Nilai/Chart -->
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-8 h-8">
                          <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 006 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0118 16.5h-2.25m-7.5 0h7.5m-7.5 0l-1 3m8.5-3l1 3m0 0l.5 1.5m-.5-1.5h-9.5m0 0l-.5 1.5M9 11.25v1.5M12 9v3.75m3-6v6" />
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-gray-800 group-hover:text-green-600 transition">Lihat KHS / Nilai</h4>
                        <p class="text-sm text-gray-500 mt-1">Cek hasil belajar dan transkrip nilai.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>