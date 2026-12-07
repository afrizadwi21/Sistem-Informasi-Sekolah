<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Data Pengguna - Sistem Akademik</title>
</head>
<body class="bg-slate-50 text-slate-900">

<!-- SIDEBAR -->
@include('partials.sidebar')

<!-- MAIN CONTENT -->
<div class="ml-64 p-8">
    <div class="max-w-7xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8 gap-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">Data Pengguna</h2>
                <p class="text-gray-600 mt-1">Kelola akun pengguna sistem</p>
            </div>
            <div class="flex items-center gap-3">
                @include('partials.export-button', ['module_name' => 'pengguna'])
                <a href="{{ route('pengguna.tambah') }}" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                    + Tambah Pengguna
                </a>
            </div>
        </div>

        <!-- STAT CARDS -->
        <div class="stats">
            <div class="stat"><div class="k">Total Admin</div><div class="v" id="countAdmin">{{ $stats['admin'] }}</div></div>
            <div class="stat"><div class="k">Total Guru</div><div class="v" id="countGuru">{{ $stats['guru'] }}</div></div>
            <div class="stat"><div class="k">Total Siswa</div><div class="v" id="countSiswa">{{ $stats['siswa'] }}</div></div>
        </div>

        <!-- SEARCH & FILTER -->
        <div class="bg-white rounded-lg shadow-lg p-6 mb-8">
            <div class="flex flex-wrap gap-4 items-end">
                <div class="flex-1 min-w-[200px]">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Cari Pengguna</label>
                    <input type="text" id="searchInput" placeholder="Ketik username..." 
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                </div>
                <div class="w-48">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Filter Role</label>
                    <select id="roleFilter" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all cursor-pointer">
                        <option value="">Semua Role</option>
                        <option value="Admin">Admin</option>
                        <option value="Guru">Guru</option>
                        <option value="Siswa">Siswa</option>
                    </select>
                </div>
            </div>
        </div>

        <div id="penggunaContainer" class="mb-12">
            @include('pengguna.partials.pengguna-list')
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

<script>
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
        const role = document.getElementById('roleFilter').value;
        const params = new URLSearchParams({ search, role });
        
        document.querySelectorAll('.export-link').forEach(link => {
            const url = new URL(link.href);
            url.search = params.toString();
            link.href = url.toString();
        });
    };

    const fetchData = debounce(() => {
        const search = document.getElementById('searchInput').value;
        const role = document.getElementById('roleFilter').value;

        updateExportLinks();

        fetch("{{ route('pengguna.cariAjax') }}?" + new URLSearchParams({
            search: search,
            role: role
        }))
        .then(res => res.json())
        .then(data => {
            document.getElementById('penggunaContainer').innerHTML = data.html;
            document.getElementById('countAdmin').textContent = data.stats.admin;
            document.getElementById('countGuru').textContent = data.stats.guru;
            document.getElementById('countSiswa').textContent = data.stats.siswa;
        })
        .catch(err => console.error('Error fetching data:', err));
    }, 300);

    document.getElementById('searchInput').addEventListener('input', fetchData);
    document.getElementById('roleFilter').addEventListener('change', fetchData);

    // DELETE CONFIRMATION
    function confirmDelete(id) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data pengguna yang dihapus tidak dapat dikembalikan!",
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
