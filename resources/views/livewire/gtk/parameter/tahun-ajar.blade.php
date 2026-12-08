<div>
    <div class="input-group">
        <select id="gtk-tahun-ajar" wire:model="selectedTahunAjar"
            class="form-select border-0 dash-filter-picker shadow" title="Pilih Tahun Ajar">
            <option value="">Pilih Tahun Ajar</option>
            @foreach ($tahunAjars as $tahunAjar)
                <option value="{{ $tahunAjar->ms_tahun_ajar_id }}">
                    {{ $tahunAjar->nama_tahun_ajar }}
                </option>
            @endforeach
        </select>
        <span class="input-group-text bg-primary border-primary text-white">
            <i class="ri-calendar-2-line"></i>
        </span>
    </div>

    <script>
        document.addEventListener('livewire:load', function () {
            Livewire.emit('parameterUpdated', null, @json($selectedTahunAjar));
        });
    </script>
</div>
