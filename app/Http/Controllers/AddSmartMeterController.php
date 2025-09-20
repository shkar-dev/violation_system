<?php

namespace App\Http\Controllers;

use App\Livewire\Pages\AddSmartMeter;
use App\Models\Image;
use App\Models\Meter;
use App\Models\MeterImage;
use App\Models\Role;
use App\Models\TmpImage;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AddSmartMeterController extends Controller
{
    public function storeSmartMeter(Request $request)
    {

        $request->validate([
            'account_number' => ['required', 'string', 'max:255'],
            'subscriber_name' => ['required', 'string', 'max:255'],
            'subscriber_number' => ['required', 'string', 'max:255'],
            'classic_meter' => ['required', 'string', 'max:255'],
            'new_smart_meter' => ['required', 'string', 'max:255'],
            'replaced_smart_meter' => ['required', 'string', 'max:255'],
            'date' => ['required', 'string', 'max:255'],
            'note' => ['required', 'string', 'max:255'],
            'images' => ['required'],
        ]);

        try {
            DB::beginTransaction();
            $images = [];
            foreach ($request->images as $image) {
                $images[] = TmpImage::where('image_path', '=', $image)->first();
                TmpImage::where('image_path', '=', $image)->delete();
            }

            $imageId = [];
            foreach ($images as $image) {
                $savedImage = Image::create([
                    'image_path' => $image->image_path
                ]);
                $imageId[] = $savedImage->id;
            }

            $data = Meter::create([
                'account_number' => $request->account_number,
                'subscriber_name' => $request->subscriber_name,
                'subscriber_number' => $request->subscriber_number,
                'classic_meter' => $request->classic_meter,
                'new_smart_meter' => $request->new_smart_meter,
                'replaced_smart_meter' => $request->replaced_smart_meter,
                'date' => $request->date,
                'user_id' =>  Auth::user()->id,
                'note' => $request->note,
            ]);

            foreach ($imageId as $image) {
                MeterImage::create([
                    'meter_id' => $data->id,
                    'image_id' => $image,
                ]);
            }


            DB::commit();
            return redirect()->back()->with('success', 'meter added successfully');
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteMeter(Request $request)
    {
        DB::beginTransaction();
        try {
            Meter::destroy($request->id);
            DB::commit();
            return redirect()->back()->with('success', 'Meter deleted successfully');
        } catch (Exception $e) {
            DB::rollBack();
            if ($e->getCode() == 23000)
                return redirect()->back()->with('failed', "there was an error deleting the group");
            return redirect()->back()->with('failed', $e->getMessage());
        }
    }
}
