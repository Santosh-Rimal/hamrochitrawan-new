<?php

namespace App\Livewire\Backend\News;

use App\Models\Notice;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $perPage = 10;

    protected $queryString = ['search'];

    public function render()
    {
        $notices = Notice::paginate($this->perPage); 

        return view('livewire.backend.news.index', [
            'notices' => $notices,
        ]);
    }

    public function deleteNotice($id)
    {
        $notice = Notice::findOrFail($id);

        // Delete associated image if exists
        if ($notice->image) {
            Storage::disk('public')->delete($notice->image);
        }

        $notice->delete();

        session()->flash('message', 'Notice deleted successfully.');
        $this->resetPage();
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }
}