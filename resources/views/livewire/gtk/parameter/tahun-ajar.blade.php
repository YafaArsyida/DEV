<div>
    <div class="d-flex flex-column flex-sm-row gap-2">
        @if ($showJenjang)
            <div class="input-group">
                <select id="gtk-jenjang" wire:model="selectedJenjang"
                    class="form-select border-0 dash-filter-picker shadow" title="Pilih Jenjang"
                    @if ($jenjangs->isEmpty()) disabled @endif>
                    <option value="">Pilih Jenjang</option>
                    @foreach ($jenjangs as $jenjang)
                        <option value="{{ $jenjang->ms_jenjang_id }}">
                            {{ $jenjang->nama_jenjang }}
                        </option>
                    @endforeach
                </select>
                <span class="input-group-text bg-primary border-primary text-white">
                    <i class="ri-building-2-line"></i>
                </span>
            </div>
        @endif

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
    </div>

    <script>
        document.addEventListener('livewire:load', function () {
            Livewire.emit(
                'parameterUpdated',
                @json($showJenjang ? $selectedJenjang : null),
                @json($selectedTahunAjar)
            );
        });
    </script>
</div>
