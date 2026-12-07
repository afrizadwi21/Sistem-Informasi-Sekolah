<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Mata Pelajaran Diampu</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100">

@include('partials.sidebar')

<main class="ml-72 min-h-screen p-8">
    <div class="mb-10">
        <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Mata Pelajaran Diampu</h2>
        <p class="text-slate-500 mt-2">Kelola data pembagian tugas mengajar guru dengan mudah.</p>
    </div>

    <!-- Stats Section -->
    <div class="stats">
        <div class="stat"><div class="k">Total Pengampu</div><div class="v" id="totalPengampu">{{ $totalPengampu }}</div></div>
        <div class="stat"><div class="k">Total Guru</div><div class="v" id="totalGuru">{{ $totalGuru }}</div></div>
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

    <!-- Controls Section -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100 mb-8">
        <div class="flex flex-col md:flex-row gap-4 justify-between items-center">
            <div class="flex flex-col md:flex-row gap-4 w-full md:w-auto">
                <div class="relative group">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 group-focus-within:text-blue-500 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </span>
                    <input type="text" id="searchInput" placeholder="Cari guru atau mapel..." 
                           class="pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none w-full md:w-64">
                </div>
                
                <select id="guruFilter" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                    <option value="">Semua Guru</option>
                    @foreach($ar_guru as $g)
                        <option value="{{ $g->id_guru }}">{{ $g->nama }}</option>
                    @endforeach
                </select>

                <select id="kelasFilter" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 transition-all outline-none">
                    <option value="">Semua Kelas</option>
                    @foreach($ar_kelas as $k)
                        <option value="{{ $k->id_kelas }}">{{ $k->kelas }}</option>
                    @endforeach
                </select>
            </div>
            
            @if(Auth::user()->role === 'Admin')
            <div class="flex items-center gap-2 w-full md:w-auto mt-4 md:mt-0">
                @include('partials.export-button', ['module_name' => 'maped'])
                <a href="{{ route('maped.Tambahmaped') }}" 
                   class="w-full md:w-auto px-6 py-2.5 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition-all duration-200 font-bold shadow-lg shadow-blue-600/30 flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Mapel Diampu
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Main Content List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="mapedContainer">
        @include('maped.partials.maped-list')
    </div>
</main>

<script>
    const searchInput = document.getElementById('searchInput');
    const guruFilter = document.getElementById('guruFilter');
    const kelasFilter = document.getElementById('kelasFilter');
    const mapedContainer = document.getElementById('mapedContainer');

    function updateExportLinks() {
        const search = searchInput.value;
        const guru = guruFilter.value;
        const kelas = kelasFilter.value;
        const params = new URLSearchParams({ search, guru, kelas });
        
        document.querySelectorAll('.export-link').forEach(link => {
            const url = new URL(link.href);
            url.search = params.toString();
            link.href = url.toString();
        });
    }

    function performSearch() {
        const search = searchInput.value;
        const guru = guruFilter.value;
        const kelas = kelasFilter.value;

        updateExportLinks();

        fetch(`{{ route('maped.cariAjax') }}?search=${search}&guru=${guru}&kelas=${kelas}`)
            .then(response => response.json())
            .then(data => {
                mapedContainer.innerHTML = data.html;
                document.getElementById('totalPengampu').innerText = data.counts.totalPengampu;
                document.getElementById('totalGuru').innerText = data.counts.totalGuru;
            });
    }

    searchInput.addEventListener('input', performSearch);
    guruFilter.addEventListener('change', performSearch);
    kelasFilter.addEventListener('change', performSearch);

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus data ini?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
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