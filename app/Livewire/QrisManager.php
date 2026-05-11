<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class QrisManager extends Component
{
    use WithFileUploads;

    public $qris_image;
    public $warung_name;
    public $qris_id;
    public $current_qris_path;

    public function mount()
    {
        $user = auth()->user();
        $this->warung_name = $user->warung_name ?? 'Warung Pak Budi';
        $this->qris_id = $user->qris_id ?? '936-4521-QRIS';
        $this->current_qris_path = $user->qris_path;
    }

    public function updatedQrisImage()
    {
        $this->validate([
            'qris_image' => 'image|mimes:jpeg,png,jpg,webp|max:2048', // 2MB Max, allowed formats
        ]);

        // Store the new image
        $path = $this->qris_image->store('qris-codes', 'public');

        // Delete old image if exists
        if ($this->current_qris_path) {
            Storage::disk('public')->delete($this->current_qris_path);
        }

        // Update user record
        auth()->user()->update([
            'qris_path' => $path
        ]);

        $this->current_qris_path = $path;
        $this->dispatch('qris-updated');
    }

    public function render()
    {
        return view('livewire.qris-manager');
    }
}
