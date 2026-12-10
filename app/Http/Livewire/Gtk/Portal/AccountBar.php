<?php

namespace App\Http\Livewire\Gtk\Portal;

use App\Http\Livewire\Gtk\Concerns\InteractsWithGtkPortal;
use Livewire\Component;

class AccountBar extends Component
{
    use InteractsWithGtkPortal;

    public function render()
    {
        return view('livewire.gtk.portal.account-bar', $this->requireStudentContext());
    }
}
