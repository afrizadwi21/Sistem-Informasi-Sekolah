<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.app-head')
    <title>Data Berita</title>
</head>
<body class="bg-gray-100">

<!-- Sidebar -->
@include('partials.sidebar')

<!-- Main Content -->
<div class="ml-64 p-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-800">Data Berita</h2>
        <p class="text-gray-600 mt-1">Kelola informasi dan pengumuman sekolah</p>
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

    <!-- Search & Actions -->
    <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
        <div class="flex flex-wrap gap-4 items-end">
            <div class="flex-1 min-w-[200px]">
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Judul atau Isi Berita</label>
                <input type="text" id="searchInput" 
                       placeholder="Ketik kata kunci..." 
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
            </div>
            @if(Auth::user()->role === 'Admin' || Auth::user()->role === 'Guru')
            <div class="flex items-center gap-2">
                @include('partials.export-button', ['module_name' => 'berita'])
                <a href="{{ route('berita.tambah') }}" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-medium">
                    + Tambah Berita
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Berita List -->
    <div id="beritaContainer" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @include('berita.partials.berita-list')
    </div>

    <footer class="mt-12 text-center text-gray-600 pb-6">
        <p>&copy; {{ date('Y') }} Muhammad Afriza Dwi.</p>
    </footer>
</div>

<!-- Detail Modal -->
<div id="detailModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle" class="text-2xl font-bold text-gray-800 mt-2"></h2>
        <p class="text-sm text-gray-500 mt-1">Oleh: <span id="modalAuthor"></span> • <span id="modalDate"></span></p>
        <div id="modalContent" class="mt-4 text-gray-700 whitespace-pre-line"></div>
        <div class="mt-6 flex justify-end">
            <button onclick="closeModal()" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<script>
    function showDetail(judul, isi, penulis, tanggal) {
        document.getElementById('modalTitle').textContent = judul;
        document.getElementById('modalAuthor').textContent = penulis;
        document.getElementById('modalDate').textContent = tanggal;
        document.getElementById('modalContent').textContent = isi;
        document.getElementById('detailModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('detailModal').style.display = 'none';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('detailModal');
        if (event.target === modal) {
            closeModal();
        }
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

        fetch("{{ route('berita.Berita') }}?" + new URLSearchParams({ search: search }), {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            document.getElementById('beritaContainer').innerHTML = html;
        })
        .catch(err => console.error('Error fetching data:', err));
    }, 300);

    document.getElementById('searchInput').addEventListener('input', fetchData);

    // Delete Confirmation
    function confirmDelete(id, judul) {
        Swal.fire({
            title: 'Hapus Berita?',
            text: `Berita "${judul}" akan dihapus permanen!`,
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