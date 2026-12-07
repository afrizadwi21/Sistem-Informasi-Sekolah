<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Data Siswa - Sistem Akademik</title>
</head>
<body class="bg-slate-50 text-slate-900">

<!-- SIDEBAR -->
@include('partials.sidebar')

<!-- MAIN CONTENT -->
<div class="flex-1 flex flex-col min-h-screen">

    <div class="transition-all duration-300 lg:ml-64 p-4 md:p-8 flex-1">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Data Siswa</h2>
                <p class="text-gray-600 mt-1">Kelola dan pantau informasi seluruh siswa</p>
            </div>
            @if(Auth::user()->role === 'Admin')
            <div class="flex items-center gap-3">
                @include('partials.export-button', ['module_name' => 'siswa'])
                <a href="{{ route('siswa.tambah') }}" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                    + Tambah Siswa
                </a>
            </div>
            @endif
        </div>

        <!-- STAT CARDS -->
        <div class="stats">
            <button type="button" onclick="showPopModal('Laki-laki')" class="stat">
                <div class="k">Total Siswa Laki-laki</div>
                <div class="v" id="countMale">{{ count($maleList) }}</div>
                <div class="hint">Klik untuk lihat daftar →</div>
            </button>
            <button type="button" onclick="showPopModal('Perempuan')" class="stat">
                <div class="k">Total Siswa Perempuan</div>
                <div class="v" id="countFemale">{{ count($femaleList) }}</div>
                <div class="hint">Klik untuk lihat daftar →</div>
            </button>
        </div>

        <!-- SEARCH & FILTER (ALIGNED WITH ABSENSI) -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <div class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Data Siswa</label>
                    <div class="relative group">
                        <input type="text" id="searchInput" placeholder="Ketik NIS, nama, atau alamat..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>
                </div>
                <div class="w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Filter Gender</label>
                    <select id="genderFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all cursor-pointer">
                        <option value="">Semua Gender</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>
        </div>

        <div id="siswaContainer" class="mb-12">
            @include('siswa.partials.siswa-list')
        </div>

        @if(session('success'))
            <script>
                Swal.fire({
                    icon: 'success',
                    title: 'BERHASIL!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#4f46e5',
                    customClass: { popup: 'rounded-[2rem]' }
                });
            </script>
        @endif
    </div>
</div>

<!-- BIODATA MODAL -->
<div id="biodataModal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-md modal-overlay opacity-0"></div>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl overflow-hidden relative z-10 modal-container scale-95 opacity-0">
            <div class="relative h-48 bg-slate-900 overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-indigo-600/40 to-slate-900"></div>
                <!-- Abstract Pattern -->
                <div class="absolute -right-20 -top-20 w-64 h-64 rounded-full bg-white/5 border border-white/10"></div>
                <div class="absolute left-10 bottom-10 w-32 h-32 rounded-full bg-indigo-500/10 border border-white/5"></div>
                
                <button onclick="closeModal('biodataModal')" class="absolute top-8 right-8 w-12 h-12 flex items-center justify-center bg-white/10 hover:bg-white/20 text-white rounded-2xl backdrop-blur-md transition-all z-20">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="relative px-12 pb-12">
                <!-- Profile Image -->
                <div class="absolute -top-24 left-12 w-48 h-48 rounded-[2.5rem] bg-white p-3 shadow-2xl border-2 border-slate-100">
                    <img id="bioPhoto" src="" alt="" class="w-full h-full object-cover rounded-[2rem] bg-slate-50">
                </div>

                <div class="pt-28">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 id="bioName" class="text-4xl font-black text-slate-900 tracking-tightest"></h3>
                            <div class="flex items-center gap-2 mt-2">
                                <span id="bioGender" class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest text-white"></span>
                                <span class="w-1 h-1 bg-slate-300 rounded-full"></span>
                                <span id="bioNIS" class="text-sm font-bold text-slate-400"></span>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest leading-none mb-1">ID SISWA</p>
                            <p id="bioID" class="text-2xl font-black text-slate-900"></p>
                        </div>
                    </div>

                    <div class="mt-12 grid grid-cols-1 gap-8">
                        <div>
                            <p class="text-[10px] font-black text-indigo-500 uppercase tracking-[0.2em] mb-3">ALAMAT TEMPAT TINGGAL</p>
                            <div class="p-8 bg-slate-50 border border-slate-100 rounded-[2rem] relative overflow-hidden group">
                                <div class="absolute right-0 top-0 w-24 h-24 bg-indigo-500/5 rotate-45 translate-x-12 -translate-y-12"></div>
                                <p id="bioAddress" class="text-slate-600 font-bold leading-relaxed text-lg italic"></p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-12 flex gap-4">
                        @if(Auth::user()->role !== 'Siswa')
                        <a id="btnBioEdit" href="" class="flex-1 py-4 bg-slate-900 text-white rounded-2xl hover:bg-indigo-600 transition-all font-black text-xs text-center uppercase tracking-widest">Update Data</a>
                        @endif
                        <button onclick="closeModal('biodataModal')" class="px-8 py-4 bg-slate-50 text-slate-400 rounded-2xl hover:bg-slate-100 transition-all font-bold text-xs uppercase tracking-widest">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- POP-LIST MODAL (SHOW NAMES) -->
<div id="popModal" class="fixed inset-0 z-[60] hidden">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-md modal-overlay opacity-0"></div>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-md overflow-hidden relative z-10 modal-container scale-95 opacity-0">
            <div class="p-10">
                <div class="flex items-center justify-between mb-10">
                    <div>
                        <h3 class="text-3xl font-black text-slate-900 tracking-tightest" id="popTitle"></h3>
                        <p class="text-slate-500 text-sm font-bold mt-1" id="popSubtitle"></p>
                    </div>
                    <button onclick="closeModal('popModal')" class="w-12 h-12 flex items-center justify-center bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 rounded-2xl transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="max-h-[25rem] overflow-y-auto pr-4 custom-scrollbar" id="popContent">
                    <!-- Names list injected here -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // GLOBAL STATS
    let globalStats = {
        male: @json($maleList),
        female: @json($femaleList)
    };

    // AJAX SEARCH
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
        const gender = document.getElementById('genderFilter').value;
        const params = new URLSearchParams({ search, gender });
        
        document.querySelectorAll('.export-link').forEach(link => {
            const url = new URL(link.href);
            url.search = params.toString();
            link.href = url.toString();
        });
    };

    const fetchData = debounce(() => {
        const search = document.getElementById('searchInput').value;
        const gender = document.getElementById('genderFilter').value;

        updateExportLinks();

        fetch("{{ route('siswa.cariAjax') }}?" + new URLSearchParams({
            search: search,
            gender: gender
        }))
        .then(res => res.json())
        .then(data => {
            document.getElementById('siswaContainer').innerHTML = data.html;
            
            // Update stats
            document.getElementById('countMale').textContent = data.stats.male.length;
            document.getElementById('countFemale').textContent = data.stats.female.length;
            
            // Sync global stats for modals
            globalStats.male = data.stats.male;
            globalStats.female = data.stats.female;
        })
        .catch(err => console.error('Error fetching data:', err));
    }, 300);

    document.getElementById('searchInput').addEventListener('input', fetchData);
    document.getElementById('genderFilter').addEventListener('change', fetchData);

    // MODAL LOGIC
    function openModalAnim(modalId) {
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

    // SHOW BIODATA
    function showBiodata(s) {
        document.getElementById('bioPhoto').src = s.foto || 'https://ui-avatars.com/api/?name=' + encodeURI(s.nama) + '&background=f1f5f9&color=6366f1&size=512';
        document.getElementById('bioName').textContent = s.nama;
        document.getElementById('bioNIS').textContent = 'NIS: ' + s.nis;
        document.getElementById('bioID').textContent = '#' + s.id_siswa;
        document.getElementById('bioAddress').textContent = s.alamat || 'Alamat belum dilengkapi.';
        
        const gBadge = document.getElementById('bioGender');
        gBadge.textContent = s.jenis_kelamin;
        gBadge.className = `px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest text-white ${s.jenis_kelamin == 'Laki-laki' ? 'bg-blue-500' : 'bg-pink-500'}`;

        document.getElementById('btnBioEdit').href = "{{ route('siswa.edit', ':id') }}".replace(':id', s.id_siswa);

        openModalAnim('biodataModal');
    }

    // SHOW POP LIST (GENDER NAMES)
    function showPopModal(gender) {
        const names = gender === 'Laki-laki' ? globalStats.male : globalStats.female;
        const color = gender === 'Laki-laki' ? 'indigo' : 'pink';
        
        document.getElementById('popTitle').textContent = `Siswa ${gender}`;
        document.getElementById('popSubtitle').textContent = `Total: ${names.length} Orang ditemukan`;
        
        const content = document.getElementById('popContent');
        if (names.length === 0) {
            content.innerHTML = '<div class="text-center py-20 text-slate-300 font-bold italic">Tidak ada data</div>';
        } else {
            content.innerHTML = names.map(name => `
                <div class="flex items-center gap-5 p-5 mb-4 bg-slate-50 border border-slate-100 rounded-3xl group hover:bg-white hover:border-${color}-200 transition-all hover:scale-[1.02]">
                    <div class="w-12 h-12 rounded-2xl bg-${color}-500 text-white flex items-center justify-center font-black text-xl shadow-lg shadow-${color}-500/20">
                        ${name.charAt(0)}
                    </div>
                    <span class="font-black text-slate-700 tracking-tight">${name}</span>
                </div>
            `).join('');
        }

        openModalAnim('popModal');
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