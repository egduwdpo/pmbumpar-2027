@php $perPageAktif = (int) request('per_page', 10); @endphp
<div class="flex flex-wrap items-center justify-between gap-3 mt-4 text-sm text-gray-600">
    {{-- Info ringkasan + pilihan jumlah data per halaman --}}
    <div class="flex flex-wrap items-center gap-3">
        <p>Menampilkan <b>{{ $paginator->firstItem() ?? 0 }}</b> – <b>{{ $paginator->lastItem() ?? 0 }}</b> dari <b>{{ $paginator->total() }}</b> data</p>
        <label class="flex items-center gap-2">
            <span class="text-gray-400">Tampilkan</span>
            <select class="rounded-lg border border-gray-200 px-2 py-1 text-sm"
                    onchange="const u = new URL(window.location.href); u.searchParams.set('per_page', this.value); u.searchParams.delete('page'); window.location = u;">
                @foreach ([10, 15, 25, 50] as $n)
                    <option value="{{ $n }}" @selected($perPageAktif === $n)>{{ $n }}</option>
                @endforeach
            </select>
            <span class="text-gray-400">per halaman</span>
        </label>
    </div>

    {{-- Tombol navigasi --}}
    @if ($paginator->hasPages())
        <nav class="flex flex-wrap items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-1.5 rounded-lg border border-gray-200 text-gray-300">Prev</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white hover:bg-gray-50">Prev</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 text-gray-400">{{ $element }}</span>
                @endif
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="px-3 py-1.5 rounded-lg bg-blue-600 text-white font-semibold">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white hover:bg-gray-50">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg border border-gray-200 bg-white hover:bg-gray-50">Next</a>
            @else
                <span class="px-3 py-1.5 rounded-lg border border-gray-200 text-gray-300">Next</span>
            @endif
        </nav>
    @endif
</div>