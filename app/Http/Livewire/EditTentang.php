<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Tentang; // Adjust based on your model
use Livewire\WithFileUploads;

class EditTentang extends Component
{
    use WithFileUploads;

    public $section1_title, $section1_description1, $section1_description2;
    public $section1_image1, $section1_image2;
    public $vision_title, $vision_description, $vision_image1, $vision_image2;
    public $mission_title, $mission_description, $mission_image;

    public function mount()
    {
        // Load existing data (assuming a single record for simplicity)
        $tentang = Tentang::firstOrCreate([]);
        $this->section1_title = $tentang->section1_title ?? 'TASTY FOOD';
        $this->section1_description1 = $tentang->section1_description1 ?? 'Lorem ipsum...';
        $this->section1_description2 = $tentang->section1_description2 ?? 'Lorem ipsum...';
        $this->vision_title = $tentang->vision_title ?? 'VISI';
        $this->vision_description = $tentang->vision_description ?? 'Lorem ipsum...';
        $this->mission_title = $tentang->mission_title ?? 'MISI';
        $this->mission_description = $tentang->mission_description ?? 'Lorem ipsum...';
    }

    public function save()
    {
        $this->validate([
            'section1_title' => 'required|string|max:255',
            'section1_description1' => 'required|string',
            'section1_description2' => 'required|string',
            'vision_title' => 'required|string|max:255',
            'vision_description' => 'required|string',
            'mission_title' => 'required|string|max:255',
            'mission_description' => 'required|string',
            'section1_image1' => 'nullable|image|max:2048',
            'section1_image2' => 'nullable|image|max:2048',
            'vision_image1' => 'nullable|image|max:2048',
            'vision_image2' => 'nullable|image|max:2048',
            'mission_image' => 'nullable|image|max:2048',
        ]);

        $tentang = Tentang::firstOrCreate([]);

        // Handle file uploads
        if ($this->section1_image1) {
            $tentang->section1_image1 = $this->section1_image1->store('tentang', 'public');
        }
        if ($this->section1_image2) {
            $tentang->section1_image2 = $this->section1_image2->store('tentang', 'public');
        }
        if ($this->vision_image1) {
            $tentang->vision_image1 = $this->vision_image1->store('tentang', 'public');
        }
        if ($this->vision_image2) {
            $tentang->vision_image2 = $this->vision_image2->store('tentang', 'public');
        }
        if ($this->mission_image) {
            $tentang->mission_image = $this->mission_image->store('tentang', 'public');
        }

        // Update text fields
        $tentang->update([
            'section1_title' => $this->section1_title,
            'section1_description1' => $this->section1_description1,
            'section1_description2' => $this->section1_description2,
            'vision_title' => $this->vision_title,
            'vision_description' => $this->vision_description,
            'mission_title' => $this->mission_title,
            'mission_description' => $this->mission_description,
        ]);

        session()->flash('message', 'Tentang updated successfully!');
    }

    public function render()
    {
        return view('livewire.edit-tentang');
    }
}