<?php

namespace App\Livewire\Backend\News;

use App\Models\Notice;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Create extends Component
{
    use WithFileUploads;

    // Form fields
    public $title = '';
    public $description = '';
    public $type = '';
    public $publish_date = '';
    public $expiry_date = '';
    public $is_active = true;
    public $link = '';
    public $image = null;
    public $imagePreview = null;

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'type' => 'required|string|in:Announcement,Notice,Event',
        'publish_date' => 'required|date',
        'expiry_date' => 'nullable|date|after_or_equal:publish_date',
        'is_active' => 'boolean',
        'link' => 'nullable|url|max:255',
        'image' => 'nullable|image|max:2048',
    ];

    public function mount()
    {
        $this->publish_date = now()->format('Y-m-d');
    }

    public function updatedImage()
    {
        $this->validateOnly('image');
        $this->imagePreview = $this->image->temporaryUrl();
    }

    public function save()
    {
        $this->validate();

        $data = [
            'title' => $this->title,
            'description' => $this->description,
            'type' => $this->type,
            'publish_date' => $this->publish_date,
            'expiry_date' => $this->expiry_date ?: null,
            'is_active' => $this->is_active,
            'link' => $this->link,
        ];

        if ($this->image) {
            $path = $this->image->store('notices', 'public');
            $data['image'] = $path;
        }

        Notice::create($data);

        session()->flash('message', 'Notice created successfully.');

        return redirect()->route('backend.news.index');
    }

    public function render()
    {
        return view('livewire.backend.news.create');
    }
}