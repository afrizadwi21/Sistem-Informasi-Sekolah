<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Data Mata Pelajaran</title>
</head>
<body class="bg-gray-100">

<!-- SIDEBAR -->
@include('partials.sidebar')

<!-- MAIN CONTENT -->
<div class="flex-1 flex flex-col min-h-screen">

    <div class="transition-all duration-300 lg:ml-64 p-4 md:p-8 flex-1">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Mata Pelajaran</h2>
        <p class="text-gray-600 mt-1">Kelola data kurikulum dan materi pembelajaran</p>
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
        <div class="stat"><div class="k">Mapel Wajib</div><div class="v" id="totalWajib">{{ $totalWajib }}</div></div>
        <div class="stat"><div class="k">Mapel Pilihan</div><div class="v" id="totalPilihan">{{ $totalPilihan }}</div></div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <div class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Nama atau ID</label>
                <input type="text" id="searchInput" value="{{ request('search') }}" 
                       placeholder="Ketik nama atau ID mapel..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            <div class="w-48">
                <label class="block text-sm font-medium text-gray-700 mb-2">Filter Kategori</label>
                <select id="kategoriSelect" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Semua Kategori</option>
                    <option value="Wajib" {{ request('kategori') == 'Wajib' ? 'selected' : '' }}>Wajib</option>
                    <option value="Pilihan" {{ request('kategori') == 'Pilihan' ? 'selected' : '' }}>Pilihan</option>
                </select>
            </div>
            @if(Auth::user()->role === 'Admin')
            <div class="flex items-center gap-2">
                @include('partials.export-button', ['module_name' => 'mapel'])
                <a href="{{ route('mapel.Tambahmapel') }}" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                    + Tambah Mapel
                </a>
            </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="mapelContainer">
        @include('mapel.partials.mapel-list')
    </div>

    <footer class="mt-12 text-center text-gray-600 pb-6">
        <p>&copy; {{ date('Y') }} Muhammad Afriza Dwi</p>
    </footer>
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
        const kategori = document.getElementById('kategoriSelect').value;
        const params = new URLSearchParams({ search, kategori });
        
        document.querySelectorAll('.export-link').forEach(link => {
            const url = new URL(link.href);
            url.search = params.toString();
            link.href = url.toString();
        });
    };

    const fetchData = debounce(() => {
        const search = document.getElementById('searchInput').value;
        const kategori = document.getElementById('kategoriSelect').value;

        updateExportLinks();

        fetch("{{ route('mapel.cariAjax') }}?" + new URLSearchParams({
            search: search,
            kategori: kategori
        }))
        .then(res => res.json())
        .then(data => {
            document.getElementById('mapelContainer').innerHTML = data.html;
            document.getElementById('totalWajib').textContent = data.counts.totalWajib;
            document.getElementById('totalPilihan').textContent = data.counts.totalPilihan;
        })
        .catch(err => console.error('Error fetching data:', err));
    }, 300);

    document.getElementById('searchInput').addEventListener('input', fetchData);
    document.getElementById('kategoriSelect').addEventListener('change', fetchData);

    // PRINT
    document.getElementById('printBtn').addEventListener('click', (e) => {
        e.preventDefault();
        const search = document.getElementById('searchInput').value;
        const kategori = document.getElementById('kategoriSelect').value;
        const url = "{{ route('mapel.print') }}?" + new URLSearchParams({ search, kategori }).toString();
        window.open(url, '_blank');
    });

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