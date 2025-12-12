<?php

namespace App\Livewire\Admin\Menu\About;

use App\Models\About;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{

    use WithPagination;
    protected $paginationTheme = 'bootstrap';

    public $title, $description, $youtube, $about_id;

    public function rules()
    {
        return [
            'title' => 'required|string',
            'description' => 'required|longText',
            'youtube' => 'nullable',
        ];
    }

    public function resetInput()
    {
        $this->title = NULL;
        $this->description = NULL;
        $this->youtube = NULL;
    }

    public function closeModal()
    {
        $this->resetInput();
    }

    public function openModal()
    {
        $this->resetInput();
    }

    public function editAbout(int $about_id)
    {
        $about = About::findOrFail($about_id);
        $this->about_id = $about_id;
        $this->title = $about->title;
        $this->description = $about->description;
        $this->youtube = $about->youtube;
    }

    public function updateAbout()
    {
        // $validatedData = $this->validate();
        About::findOrFail($this->about_id)->update([
            'title' => $this->title,
            'description' => $this->description,
            'youtube' => $this->youtube,
        ]);
        session()->flash('message','About Updated Successfully');
        $this->closeModal();
        $this->resetInput();
    }


    public function render()
    {
        $abouts = About::all();
        return view('livewire.admin.menu.about.index', ['abouts' => $abouts])
                ->extends('layouts.admin')
                ->section('content');
    }
}
