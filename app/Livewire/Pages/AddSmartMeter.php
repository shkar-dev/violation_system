<?php

namespace App\Livewire\Pages;

use App\Models\TmpImage;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

class AddSmartMeter extends Component
{



    // public function upload()
    // {
    //     $this->validate([
    //         'file' => 'required|file|mimes:jpg,png,JPEG',
    //     ]);
    //     DB::beginTransaction();
    //     try {
    //         $path = $this->image->store('images');
    //         TmpImage::create([
    //             'image_path' => $path,
    //         ]);
    //         DB::commit();
    //     } catch (Exception $e) {
    //         DB::rollBack();
    //         Log::error($e->getMessage());
    //         return response()->json(['error' => $e->getMessage()], 500);
    //     }
    // }

    use WithFileUploads;

    public $images = [];

    public function saveImages()
    {
        foreach ($this->images as $image) {
            $path = $image->store('images', 'public');
            TmpImage::create(['image_path' => $path]);
        }
        // Clear the filepond input
        $this->reset('images');
    }


    public function showImage()
    {
        dd($this->image);
    }
    public function render()
    {
        return view('livewire.pages.add-smart-meter');
    }
}
