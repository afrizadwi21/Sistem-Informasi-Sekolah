<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Data Nilai Siswa</title>
</head>
<body class="bg-slate-50 text-slate-900">

<!-- SIDEBAR -->
@include('partials.sidebar')

<!-- MAIN CONTENT -->
<div class="flex-1 flex flex-col min-h-screen">

    <div class="transition-all duration-300 lg:ml-64 p-4 md:p-8 flex-1">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Nilai Akademik</h2>
                <p class="text-slate-500 mt-1">Pantau dan kelola pencapaian akademik siswa</p>
            </div>
            @if(Auth::user()->role !== 'Siswa')
            <div class="flex items-center gap-2">
                @include('partials.export-button', ['module_name' => 'nilai'])
                <a href="{{ route('nilai.Tambahnilai') }}" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                    + Input Nilai Baru
                </a>
            </div>
            @endif
        </div>
        

        <!-- STAT CARDS -->
        <div class="stats">
            <button type="button" onclick="showListModal('Lulus')" class="stat">
                <div class="k">Siswa Lulus</div>
                <div class="v" id="countLulus">{{ count($lulusList) }}</div>
                <div class="hint">Klik untuk lihat nama →</div>
            </button>
            <button type="button" onclick="showListModal('Tidak Lulus')" class="stat">
                <div class="k">Belum Lulus</div>
                <div class="v" id="countTidakLulus">{{ count($tidakLulusList) }}</div>
                <div class="hint">Klik untuk lihat nama →</div>
            </button>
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

        <div class="bg-white rounded-3xl shadow-sm border border-slate-100 overflow-hidden mb-6">
            <div class="p-6 bg-slate-50/50">
                <div class="flex flex-wrap gap-4 items-center">
                    <div class="flex-1 min-w-[300px] relative">
                        <span class="absolute inset-y-0 left-4 flex items-center text-slate-400">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </span>
                        <input type="text" id="searchInput" placeholder="Cari nama siswa..." 
                               class="w-full pl-11 pr-4 py-3.5 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 transition-all outline-none">
                    </div>
                    <div class="w-64 relative">
                        <select id="mapelSelect" class="w-full px-5 py-3.5 bg-white border border-slate-200 rounded-2xl focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-500 transition-all outline-none cursor-pointer appearance-none text-slate-600 font-medium">
                            <option value="">Semua Mata Pelajaran</option>
                            @foreach($mapelList as $ml)
                                <option value="{{ $ml->id_mapel }}">{{ $ml->nama_mapel }}</option>
                            @endforeach
                        </select>
                        <span class="absolute right-4 top-4.5 text-slate-400 pointer-events-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </span>
                    </div>
                </div>
            </div>

            <div id="nilaiContainer">
                @include('nilai.partials.nilai-list')
            </div>
        </div>

        <footer class="mt-12 text-center text-slate-500 pb-6 text-sm">
            <p>&copy; {{ date('Y') }} Muhammad Afriza Dwi</p>
        </footer>
    </div>
</div>

<div id="detailModal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm modal-overlay opacity-0"></div>
    <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-0">
        <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-lg overflow-hidden relative z-10 modal-container scale-95 opacity-0">
            <div class="p-8 text-left">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-2xl font-bold text-slate-900 tracking-tight">Rincian Nilai</h3>
                    <button onclick="closeModal('detailModal')" class="w-10 h-10 flex items-center justify-center bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="bg-slate-50 rounded-2xl p-6 mb-8 border border-slate-100">
                    <div class="flex items-center gap-5">
                        <div id="modalInitial" class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-indigo-600 text-white flex items-center justify-center font-black text-2xl shadow-lg shadow-indigo-500/20"></div>
                        <div>
                            <p id="modalStudent" class="font-bold text-slate-900 text-xl"></p>
                            <p id="modalSubject" class="text-indigo-600 font-semibold text-sm"></p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div class="p-5 bg-white border border-slate-100 rounded-3xl text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Nilai UTS</p>
                        <p id="modalUTS" class="text-2xl font-black text-slate-900"></p>
                    </div>
                    <div class="p-5 bg-white border border-slate-100 rounded-3xl text-center">
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Nilai UAS</p>
                        <p id="modalUAS" class="text-2xl font-black text-slate-900"></p>
                    </div>
                </div>

                <div class="p-6 bg-slate-900 rounded-[1.5rem] text-white shadow-2xl relative overflow-hidden group">
                    <div class="absolute -right-4 -bottom-4 opacity-10 group-hover:scale-110 transition-transform">
                        <svg class="w-24 h-24" fill="white" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                    </div>
                    <div class="relative z-10 flex items-center justify-between">
                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Nilai Akhir</p>
                            <p id="modalFinal" class="text-4xl font-black"></p>
                        </div>
                        <div id="modalStatusBadge" class="px-4 py-2 rounded-xl text-xs font-black uppercase tracking-tighter"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="listModal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm modal-overlay opacity-0"></div>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-md overflow-hidden relative z-10 modal-container scale-95 opacity-0">
            <div class="p-8">
                <div class="flex items-center justify-between mb-8">
                    <div>
                        <h3 class="text-2xl font-bold text-slate-900 tracking-tight" id="listModalTitle">Daftar Siswa</h3>
                        <p class="text-slate-500 text-sm mt-1" id="listModalSubtitle"></p>
                    </div>
                    <button onclick="closeModal('listModal')" class="w-10 h-10 flex items-center justify-center bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-xl transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="max-h-96 overflow-y-auto pr-2 custom-scrollbar" id="listModalContent">
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let currentStats = {
        lulus: @json($lulusList),
        tidakLulus: @json($tidakLulusList)
    };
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
        const mapel = document.getElementById('mapelSelect').value;
        const params = new URLSearchParams({ search, mapel });
        
        document.querySelectorAll('.export-link').forEach(link => {
            const url = new URL(link.href);
            url.search = params.toString();
            link.href = url.toString();
        });
    };

    const fetchData = debounce(() => {
        const search = document.getElementById('searchInput').value;
        const mapel = document.getElementById('mapelSelect').value;

        updateExportLinks();

        fetch("{{ route('nilai.cariAjax') }}?" + new URLSearchParams({
            search: search,
            mapel: mapel
        }))
        .then(res => res.json())
        .then(data => {
            document.getElementById('nilaiContainer').innerHTML = data.html;
            
            // Update stats
            document.getElementById('countLulus').textContent = data.stats.lulus.length;
            document.getElementById('countTidakLulus').textContent = data.stats.tidakLulus.length;
            
            // Update global names storage
            currentStats.lulus = data.stats.lulus;
            currentStats.tidakLulus = data.stats.tidakLulus;
        })
        .catch(err => console.error('Error fetching data:', err));
    }, 300);

    document.getElementById('searchInput').addEventListener('input', fetchData);
    document.getElementById('mapelSelect').addEventListener('change', fetchData);

    // MODAL HELPERS
    function openModalAnimation(modalId) {
        const modal = document.getElementById(modalId);
        const overlay = modal.querySelector('.modal-overlay');
        const container = modal.querySelector('.modal-container');

        modal.classList.remove('hidden');
        document.body.classList.add('modal-active');
        
        setTimeout(() => {
            overlay.classList.replace('opacity-0', 'opacity-100');
            container.classList.replace('scale-95', 'scale-100');
            container.classList.replace('opacity-0', 'opacity-100');
        }, 10);
    }

    function closeModal(modalId) {
        const modal = document.getElementById(modalId);
        const overlay = modal.querySelector('.modal-overlay');
        const container = modal.querySelector('.modal-container');

        overlay.classList.replace('opacity-100', 'opacity-0');
        container.classList.replace('scale-100', 'scale-95');
        container.classList.replace('opacity-100', 'opacity-0');
        
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.classList.remove('modal-active');
        }, 300);
    }

    // SHOW DETAIL MODAL
    function showDetail(data) {
        document.getElementById('modalInitial').textContent = data.siswa.nama.charAt(0);
        document.getElementById('modalStudent').textContent = data.siswa.nama;
        document.getElementById('modalSubject').textContent = data.mapel.nama_mapel;
        document.getElementById('modalUTS').textContent = data.nilai_uts;
        document.getElementById('modalUAS').textContent = data.nilai_uas;
        document.getElementById('modalFinal').textContent = parseFloat(data.nilai_akhir).toFixed(1);

        const badge = document.getElementById('modalStatusBadge');
        if (data.nilai_akhir >= 75) {
            badge.textContent = 'Lulus';
            badge.className = 'px-4 py-2 rounded-xl text-xs font-black uppercase tracking-tighter bg-green-500 text-white shadow-lg shadow-green-500/30';
        } else {
            badge.textContent = 'Belum Lulus';
            badge.className = 'px-4 py-2 rounded-xl text-xs font-black uppercase tracking-tighter bg-red-500 text-white shadow-lg shadow-red-500/30';
        }

        openModalAnimation('detailModal');
    }

    // SHOW LIST MODAL (Lulus/Tidak)
    function showListModal(type) {
        const names = type === 'Lulus' ? currentStats.lulus : currentStats.tidakLulus;
        const title = document.getElementById('listModalTitle');
        const subtitle = document.getElementById('listModalSubtitle');
        const content = document.getElementById('listModalContent');

        title.textContent = type === 'Lulus' ? 'Siswa Lulus' : 'Belum Lulus';
        subtitle.textContent = `Total: ${names.length} siswa`;
        
        if (names.length === 0) {
            content.innerHTML = '<div class="text-center py-10 text-slate-400 font-medium italic">Tidak ada data</div>';
        } else {
            content.innerHTML = names.map(name => `
                <div class="flex items-center gap-4 p-4 mb-3 bg-slate-50 border border-slate-100 rounded-2xl group hover:bg-white hover:border-indigo-100 transition-all">
                    <div class="w-10 h-10 rounded-xl bg-white border border-slate-200 flex items-center justify-center text-indigo-600 font-bold group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        ${name.charAt(0)}
                    </div>
                    <span class="font-bold text-slate-700">${name}</span>
                </div>
            `).join('');
        }

        openModalAnimation('listModal');
    }

    // DELETE CONFIRMATION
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