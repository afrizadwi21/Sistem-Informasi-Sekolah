<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Data Kelas</title>
</head>
<body class="bg-gray-100">
@include('partials.sidebar')
<div class="ml-64 p-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Data Kelas</h2>
        <p class="text-gray-600 mt-1">Kelola data kelas dan lihat detail siswa per kelas</p>
    </div>

    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 1500,
                customClass: { popup: 'rounded-xl' }
            });
        </script>
    @endif

    <!-- Statistik Ringkas -->
    <div class="stats">
        <div class="stat"><div class="k">Total Kelas</div><div class="v">{{ $kelas->count() }}</div></div>
    </div>

    <!-- Form Pencarian -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <div class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Nama Kelas atau Jurusan</label>
                <input type="text" id="searchInput"
                       placeholder="Ketik nama kelas atau jurusan..."
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            @if(Auth::user()->role === 'Admin')
            <div class="flex items-center gap-2">
                @include('partials.export-button', ['module_name' => 'kelas'])
                <a href="{{ route('kelas.TambahKelas') }}" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                    + Tambah Kelas
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Daftar Kelas -->
    <div id="kelasContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @include('kelas.partials.kelas-list')
    </div>

    <footer class="mt-12 text-center text-gray-600 pb-6">
        <p>&copy; {{ date('Y') }} Muhammad Afriza Dwi. All rights reserved.</p>
    </footer>
</div>

<script>
    function toggleDetail(id) {
        const detail = document.getElementById('detail-' + id);
        detail.classList.toggle('open');
    }

    // AJAX Search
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
        const params = new URLSearchParams({ search });
        
        document.querySelectorAll('.export-link').forEach(link => {
            const url = new URL(link.href);
            url.search = params.toString();
            link.href = url.toString();
        });
    };

    const fetchData = debounce(() => {
        const search = document.getElementById('searchInput').value;

        updateExportLinks();

        fetch("{{ route('kelas.Kelas') }}?" + new URLSearchParams({
            search: search
        }), {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('kelasContainer').innerHTML = html;
        })
        .catch(err => console.error('Error fetching data:', err));
    }, 300);

    document.getElementById('searchInput').addEventListener('input', fetchData);

    // Delete Confirmation
    function confirmDelete(id, nama) {
        Swal.fire({
            title: 'Hapus Kelas?',
            text: `Kelas "${nama}" dan semua data siswanya akan dihapus permanen!`,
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