@foreach (['success' => 'okbg border-ok/30 text-ok', 'error' => 'red-50 border-bad/30 text-bad', 'info' => 'panel border-brand/20 text-brand'] as $tipe => $kelas)
    @if (session($tipe))
        <div class="mb-4 rounded-xl border px-4 py-3 text-sm font-medium bg-{{ explode(' ', $kelas)[0] }} {{ implode(' ', array_slice(explode(' ', $kelas), 1)) }}">
            {{ session($tipe) }}
        </div>
    @endif
@endforeach
@if ($errors->any())
    <div class="mb-4 rounded-xl border border-bad/30 bg-red-50 text-bad px-4 py-3 text-sm">
        <ul class="list-disc ml-5">
            @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
@endif
