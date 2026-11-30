@php
    $colspan = count($days) + 1;
    $conflictIds = $conflictIds ?? [];
    $emptyClickable = $emptyClickable ?? false;
    $contextJenjang = $contextJenjang ?? null;
    $contextTahunAjar = $contextTahunAjar ?? null;
    $contextKelas = $contextKelas ?? null;
@endphp

<div class="table-responsive">
    <table class="table table-bordered align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th class="text-nowrap" style="min-width: 120px;">Jam</th>
                @foreach ($days as $day)
                    <th class="text-center text-nowrap">{{ $hariOptions[$day] ?? $day }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @forelse ($slots as $slot)
                <tr>
                    <th class="table-light text-nowrap">
                        <div class="fw-semibold">{{ substr($slot['mulai'], 0, 5) }}</div>
                        <div class="small text-muted">{{ substr($slot['selesai'], 0, 5) }}</div>
                    </th>
                    @foreach ($days as $day)
                        <td class="align-top" style="min-width: 150px;">
                            @php $items = $matrix[$slot['key']][$day] ?? []; @endphp
                            @forelse ($items as $jadwal)
                                @php
                                    $assignment = $jadwal->ms_penugasan_guru;
                                    $isConflict = in_array($jadwal->getKey(), $conflictIds, true);
                                @endphp
                                @if ($clickable)
                                    <button type="button"
                                        class="btn btn-sm {{ $isConflict ? 'btn-soft-danger border border-danger' : 'btn-soft-primary' }} text-start w-100 mb-1 rounded-3"
                                        wire:click="showDetail({{ $jadwal->ej_jadwal_mengajar_id }})">
                                @else
                                    <div class="border rounded-3 p-2 mb-1 bg-light-subtle {{ $isConflict ? 'border-danger' : '' }}">
                                @endif
                                    <div class="fw-semibold">{{ $assignment?->ms_mata_pelajaran?->nama_mapel ?? '-' }}</div>
                                    <div class="small text-muted">{{ $assignment?->ms_kelas?->nama_kelas ?? '-' }}</div>
                                    @if ($showTeacher)
                                        <div class="small text-muted">
                                            <i class="ri-user-line me-1"></i>{{ $assignment?->ms_pegawai?->nama_pegawai ?? '-' }}
                                        </div>
                                    @endif
                                    @if ($isConflict)
                                        <div class="small text-danger fw-semibold mt-1">
                                            <i class="ri-error-warning-line me-1"></i>Bentrok
                                        </div>
                                    @endif
                                @if ($clickable)
                                    </button>
                                @else
                                    </div>
                                @endif
                            @empty
                                @if ($emptyClickable)
                                    <button type="button"
                                        class="btn btn-sm btn-soft-secondary text-start w-100 border border-dashed rounded-3"
                                        data-bs-toggle="modal" data-bs-target="#ModalAddJadwal"
                                        wire:click="$emit('showCreateJadwal', {{ (int) $contextJenjang }}, {{ (int) $contextTahunAjar }}, {{ (int) $contextKelas }}, '{{ $day }}', '{{ $slot['mulai'] }}', '{{ $slot['selesai'] }}')">
                                        <i class="ri-add-line me-1"></i><span class="small">Kosong</span>
                                    </button>
                                @else
                                    <span class="text-muted small"><i class="ri-checkbox-blank-circle-line me-1"></i>Kosong</span>
                                @endif
                            @endforelse
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $colspan }}">
                        <div class="text-center py-4">
                            <div class="avatar-md mx-auto mb-3">
                                <span class="avatar-title rounded-circle bg-light text-muted fs-24">
                                    <i class="ri-calendar-close-line"></i>
                                </span>
                            </div>
                            <h5 class="mt-2">Tidak Ada Jadwal</h5>
                            <p class="text-muted mb-0">Belum ada jadwal mengajar yang sesuai dengan filter saat ini.</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
