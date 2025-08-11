<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;



class BgRemoverController extends Controller
{
     public function index()
    {
        return view('welcome');
    }

    public function removeBackground(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:5120'
        ]);

        $imagePath = $request->file('image')->getPathName();

        $response = Http::withOptions([
    'verify' => false // Skip SSL verification
])->withHeaders([
    'X-Api-Key' => env('REMOVE_BG_API_KEY'),
])->attach(
            'image_file', file_get_contents($imagePath), $request->file('image')->getClientOriginalName()
        )->post('https://api.remove.bg/v1.0/removebg', [
            'size' => 'auto',
        ]);

        if ($response->successful()) {
            $fileName = 'bg_removed.png';
            file_put_contents(public_path($fileName), $response->body());
            return back()->with('resultImage', $fileName);
        } else {
            return back()->with('error', 'Failed to remove background.');
        }
    }
}
