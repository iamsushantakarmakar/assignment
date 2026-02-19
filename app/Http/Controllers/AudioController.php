<?php

namespace App\Http\Controllers;

use getID3;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AudioController extends Controller
{
    public function getAudioLength(Request $request){
        $request->validate([
            'audio' => 'required|file|mimes:mp3,wav,ogg,m4a,aac,flac',
        ]);

        $path = $request->file('audio')->storeAs(
            'public/audio_temp',
            time().'_'.$request->file('audio')->getClientOriginalName()
        );

        $fullPath = Storage::path($path);

        if (!file_exists($fullPath)) {
            return response()->json([
                'error' => 'File not found at path:' . $fullPath
            ], 500);
        }

        $getID3 = new getID3();
        $fileInfo = $getID3->analyze($fullPath);

        $durationSeconds = $fileInfo['playtime_seconds'] ?? 0;
        $durationFormatted = $fileInfo['playtime_string'] ?? '00:00';

        @unlink($fullPath);

        return response()->json([
            'duration_seconds' => round($durationSeconds, 2),
            'duration_formatted' => $durationFormatted,
        ]);
    }
}
