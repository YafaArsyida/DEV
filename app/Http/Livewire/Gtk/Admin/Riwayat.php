<?php

namespace App\Http\Livewire\Gtk\Admin;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkDemo;
use Livewire\Component;

class Riwayat extends Component
{
    use InteractsWithGtkDemo;

    public $search = '';

    public $aktivitas = '';

    public function render()
    {
        $store = $this->demo();
        $search = mb_strtolower(trim($this->search));

        $rows = array_values(array_filter(
            $store->data['riwayat'],
            function (array $row) use ($search) {
                if ($search !== '' && ! str_contains(mb_strtolower(($row['siswa'] ?? '').' '.$row['pelaku'].' '.$row['aktivitas']), $search)) {
                    return false;
                }
                if ($this->aktivitas && $row['aktivitas'] !== $this->aktivitas) {
                    return false;
                }

                return true;
            }
        ));

        $aktivitasList = array_values(array_unique(array_column($store->data['riwayat'], 'aktivitas')));
        sort($aktivitasList);

        $summary = [];
        foreach ($aktivitasList as $item) {
            $summary[$item] = count(array_filter(
                $store->data['riwayat'],
                static fn (array $row) => $row['aktivitas'] === $item
            ));
        }

        return view('livewire.gtk.admin.riwayat', [
            'rows' => $rows,
            'aktivitasList' => $aktivitasList,
            'summary' => $summary,
        ]);
    }
}
