<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Dashboard Absensi Siswa</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100">

<!-- SIDEBAR -->
@include('partials.sidebar')


<div class="transition-all duration-300 lg:ml-64 p-4 md:p-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Dashboard Absensi Siswa</h2>
        <p class="text-gray-600 mt-1">Kelola dan pantau kehadiran siswa</p>
    </div>

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#4f46e5',
                customClass: { popup: 'rounded-xl' }
            });
        </script>
    @endif

    <div class="stats">
        <div class="stat"><div class="k">Total Siswa</div><div class="v" id="totalStudents">{{ $totalStudents }}</div></div>
        <div class="stat"><div class="k">Hadir Hari Ini</div><div class="v" id="presentToday">{{ $presentToday }}</div></div>
        <div class="stat"><div class="k">Alpha Hari Ini</div><div class="v" id="absentToday">{{ $absentToday }}</div></div>
        <div class="stat"><div class="k">Izin Hari Ini</div><div class="v" id="onLeaveToday">{{ $onLeaveToday }}</div></div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Tren Kehadiran 7 Hari Terakhir</h3>
        <canvas id="attendanceChart" class="w-full" style="max-height: 300px;"></canvas>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <div class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Nama Siswa</label>
                <input type="text" id="searchInput" value="{{ request('search') }}" 
                       placeholder="Ketik nama siswa..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="w-48">
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter Kelas</label>
                <select id="kelasSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Semua Kelas</option>
                    @foreach($kelasList as $k)
                        <option value="{{ $k->id_kelas }}" {{ request('kelas') == $k->id_kelas ? 'selected' : '' }}>
                            {{ $k->kelas }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="w-48">
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter Status</label>
                <select id="statusSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Semua Status</option>
                    <option value="Hadir" {{ request('status') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                    <option value="Sakit" {{ request('status') == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                    <option value="Izin" {{ request('status') == 'Izin' ? 'selected' : '' }}>Izin</option>
                    <option value="Alpha" {{ request('status') == 'Alpha' ? 'selected' : '' }}>Alpha</option>
                </select>
            </div>
            <div class="w-48">
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter Tanggal</label>
                <input type="date" id="dateFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            @if(Auth::user()->role !== 'Siswa')
            <div class="flex items-center gap-2">
                @include('partials.export-button', ['module_name' => 'absensi'])
                <a href="{{ route('absensi.tambah') }}" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                    + Tambah Absensi
                </a>
              
            </div>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden h-[600px] flex flex-col">
        <div class="p-4 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <h3 class="font-bold text-gray-700">Daftar Kehadiran</h3>
            <span class="text-xs text-gray-500 italic">Scroll ke bawah untuk lihat lebih banyak</span>
        </div>
        <div class="flex-1 overflow-y-auto custom-scrollbar p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="absensiContainer">
                @include('absensi.partials.absensi-list')
            </div>
        </div>
    </div>

    <footer class="mt-12 text-center text-gray-600 pb-6">
        <p>&copy; {{ date('Y') }} Muhammad Afriza Dwi</p>
    </footer>
</div>

<script>
    let attendanceChart;
    const ctx = document.getElementById('attendanceChart').getContext('2d');
    const weeklyData = @json($weeklyData);
    
    function initChart(data) {
        const labels = data.map(d => d.date);
        const hadirData = data.map(d => d.hadir);
        const sakitData = data.map(d => d.sakit);
        const izinData = data.map(d => d.izin);
        const alphaData = data.map(d => d.alpha);

        if (attendanceChart) {
            attendanceChart.data.labels = labels;
            attendanceChart.data.datasets[0].data = hadirData;
            attendanceChart.data.datasets[1].data = sakitData;
            attendanceChart.data.datasets[2].data = izinData;
            attendanceChart.data.datasets[3].data = alphaData;
            attendanceChart.update();
        } else {
            attendanceChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [
                        {
                            label: 'Hadir',
                            data: hadirData,
                            borderColor: 'rgb(34, 197, 94)',
                            backgroundColor: 'rgba(34, 197, 94, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Sakit',
                            data: sakitData,
                            borderColor: 'rgb(234, 179, 8)',
                            backgroundColor: 'rgba(234, 179, 8, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Izin',
                            data: izinData,
                            borderColor: 'rgb(59, 130, 246)',
                            backgroundColor: 'rgba(59, 130, 246, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'Alpha',
                            data: alphaData,
                            borderColor: 'rgb(245, 66, 66)',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: { position: 'top' },
                        tooltip: { mode: 'index', intersect: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });
        }
    }

    // Initialize chart for the first time
    initChart(weeklyData);

    // LIVE SEARCH
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    const updateExportLinks = () => {
        const search = document.getElementById('searchInput').value;
        const kelas = document.getElementById('kelasSelect').value;
        const status = document.getElementById('statusSelect').value;
        const tanggal = document.getElementById('dateFilter').value;
        const params = new URLSearchParams({ search, kelas, status, tanggal });
        
        document.querySelectorAll('.export-link').forEach(link => {
            const url = new URL(link.href);
            url.search = params.toString();
            link.href = url.toString();
        });
    };

    const fetchData = debounce(() => {
        const search = document.getElementById('searchInput').value;
        const kelas = document.getElementById('kelasSelect').value;
        const status = document.getElementById('statusSelect').value;
        const tanggal = document.getElementById('dateFilter').value;

        updateExportLinks();

        fetch("{{ route('absensi.cariAjax') }}?" + new URLSearchParams({
            search: search,
            kelas: kelas,
            status: status,
            tanggal: tanggal
        }))
        .then(res => res.json())
        .then(data => {
            document.getElementById('absensiContainer').innerHTML = data.html;
            document.getElementById('totalStudents').textContent = data.counts.totalStudents;
            document.getElementById('presentToday').textContent = data.counts.presentToday;
            document.getElementById('absentToday').textContent = data.counts.absentToday;
            document.getElementById('onLeaveToday').textContent = data.counts.onLeaveToday;
            
            // Update the chart with new data from AJAX
            if (data.weeklyData) {
                initChart(data.weeklyData);
            }
        })
        .catch(err => console.error(err));
    }, 500);

    document.getElementById('searchInput').addEventListener('input', fetchData);
    document.getElementById('kelasSelect').addEventListener('change', fetchData);
    document.getElementById('statusSelect').addEventListener('change', fetchData);
    document.getElementById('dateFilter').addEventListener('change', fetchData);

    // PRINT
    document.getElementById('printBtn').addEventListener('click', () => {
        const search = document.getElementById('searchInput').value;
        const kelas = document.getElementById('kelasSelect').value;
        const status = document.getElementById('statusSelect').value;
        const tanggal = document.getElementById('dateFilter').value;
        const url = "{{ route('absensi.print') }}?" + new URLSearchParams({ search, kelas, status, tanggal }).toString();
        window.open(url, '_blank');
    });

    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444', 
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-xl',
                confirmButton: 'rounded-xl px-5 py-2.5',
                cancelButton: 'rounded-xl px-5 py-2.5'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('delete-form-' + id).submit();
            }
        });
    }

</script>

</body>
</html>