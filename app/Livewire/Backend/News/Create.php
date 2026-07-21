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
    public $image = null;          // TemporaryUploadedFile or null
    public $imagePreview = null;   // for preview

    // Edit mode flags
    public $isEdit = false;
    public $noticeId = null;

    protected $rules = [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'type' => 'required|string|in:Announcement,Notice,Event',
        'publish_date' => 'required|date',
        'expiry_date' => 'nullable|date|after_or_equal:publish_date',
        'is_active' => 'boolean',
        'link' => 'nullable|url|max:255',
        'image' => 'nullable|image|max:2048', // 2MB
    ];

    public function mount($notice = null)
    {
        if ($notice) {
            $this->isEdit = true;
            $this->noticeId = $notice->id;
            $this->title = $notice->title;
            $this->description = $notice->description;
            $this->type = $notice->type;
            $this->publish_date = $notice->publish_date?->format('Y-m-d') ?? '';
            $this->expiry_date = $notice->expiry_date?->format('Y-m-d') ?? '';
            $this->is_active = (bool) $notice->is_active;
            $this->link = $notice->link ?? '';

            // Set image preview from existing image
            if ($notice->image) {
                $this->imagePreview = Storage::url($notice->image);
            }
        } else {
            // Default publish date to today
            $this->publish_date = now()->format('Y-m-d');
        }
    }

    // When a new image is uploaded, generate a temporary preview URL
    public function updatedImage()
    {
        $this->validateOnly('image');
        $this->imagePreview = $this->image->temporaryUrl();
    }

    public function save()
    {
        $this->validate();

        if ($this->isEdit) {
            $notice = Notice::findOrFail($this->noticeId);
            $notice->title = $this->title;
            $notice->description = $this->description;
            $notice->type = $this->type;
            $notice->publish_date = $this->publish_date;
            $notice->expiry_date = $this->expiry_date ?: null;
            $notice->is_active = $this->is_active;
            $notice->link = $this->link;

            // Handle image update
            if ($this->image) {
                // Delete old image if exists
                if ($notice->image) {
                    Storage::disk('public')->delete($notice->image);
                }
                $path = $this->image->store('notices', 'public');
                $notice->image = $path;
            }
            // else keep existing image (no change)

            $notice->save();

            session()->flash('message', 'Notice updated successfully.');
        } else {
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
        }

        return redirect()->route('admin.notices.index');
    }

    public function render()
    {
        return view('livewire.backend.news.create');
    }
}