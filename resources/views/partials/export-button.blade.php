<div class="relative inline-block text-left group">
    <button type="button" class="export-btn" id="options-menu" aria-haspopup="true" aria-expanded="true">
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
        Export Data
        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
        </svg>
    </button>

    <div class="export-menu origin-top-right absolute right-0 mt-2 w-48 invisible group-hover:visible opacity-0 group-hover:opacity-100 transition-all z-50">
        <div class="py-1" role="menu" aria-orientation="vertical" aria-labelledby="options-menu">
            <a href="{{ route('export', ['module' => $module_name, 'format' => 'excel']) }}" class="export-link flex items-center px-4 py-2 text-sm" role="menuitem">
                Export Excel (.xlsx)
            </a>
            <a href="{{ route('export', ['module' => $module_name, 'format' => 'pdf']) }}" class="export-link flex items-center px-4 py-2 text-sm" role="menuitem">
                Export PDF
            </a>
            <a href="{{ route('export', ['module' => $module_name, 'format' => 'csv']) }}" class="export-link flex items-center px-4 py-2 text-sm" role="menuitem">
                Export CSV
            </a>
        </div>
    </div>
</div>
