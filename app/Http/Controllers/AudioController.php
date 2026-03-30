<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAudioRequest;
use getID3;
use Illuminate\Http\Request;

class AudioController extends Controller
{
    public function index()
    {
        return view('audio.index');
    }

    public function store(StoreAudioRequest $request)
    {
        $file = $request->file('audio');
        $name = time() . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs('audio', $name);
        $fullPath = storage_path('app/public/' . $path);
       
         $getID3 = new getID3;
         $fileInfo = $getID3->analyze($fullPath);
          $duration = null;
           if (isset($fileInfo['playtime_seconds'])) {
            $duration = gmdate("H:i:s", $fileInfo['playtime_seconds']);
        }
      
        return back()->with([
            'success' => 'Audio uploaded successfully!',
            'file' => $name,
            'duration' => $duration
        ]);
    }
}
