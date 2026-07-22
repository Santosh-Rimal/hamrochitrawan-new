<?php

namespace App\Livewire\Backend\News;

use App\Models\Notice;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Storage;

class Edit extends Component
{
    use WithFileUploads;

    public Notice $notice;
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

    public function mount(Notice $notice)
    {
        $this->notice = $notice;
        $this->title = $notice->title;
        $this->description = $notice->description;
        $this->type = $notice->type;
        $this->publish_date = $notice->publish_date?->format('Y-m-d') ?? '';
        $this->expiry_date = $notice->expiry_date?->format('Y-m-d') ?? '';
        $this->is_active = (bool) $notice->is_active;
        $this->link = $notice->link ?? '';

        if ($notice->image) {
            $this->imagePreview = Storage::url($notice->image);
        }
    }

    public function updatedImage()
    {
        $this->validateOnly('image');
        $this->imagePreview = $this->image->temporaryUrl();
    }

    public function update()
    {
        $this->validate();

        $this->notice->title = $this->title;
        $this->notice->description = $this->description;
        $this->notice->type = $this->type;
        $this->notice->publish_date = $this->publish_date;
        $this->notice->expiry_date = $this->expiry_date ?: null;
        $this->notice->is_active = $this->is_active;
        $this->notice->link = $this->link;

        if ($this->image) {
            if ($this->notice->image) {
                Storage::disk('public')->delete($this->notice->image);
            }
            $path = $this->image->store('notices', 'public');
            $this->notice->image = $path;
        }

        $this->notice->save();

        session()->flash('message', 'Notice updated successfully.');

        return redirect()->route('backend.news.index');
    }

    public function render()
    {
        return view('livewire.backend.news.edit');
    }
}