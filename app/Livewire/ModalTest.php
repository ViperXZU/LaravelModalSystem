<?php

namespace App\Livewire;

use Livewire\Component;

class ModalTest extends Component
{
    public function openModal(){
        $this->dispatch('open-modal', modalName: 'open');
    }
    public function render()
    {
        return view('livewire.modal-test');
    }
}
