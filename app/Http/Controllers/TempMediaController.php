<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;
use App\Models\TempMedia;
use Illuminate\Support\Facades\Storage;


class TempMediaController extends Controller
{
    //
    public function store(Request $request)
    {
        Gate::authorize('create', TempMedia::Class);

        $request->validate([
            'file' => 'required|file|max:2048|mimes:jpg,jpeg,png,webp,gif,mp4,mov,avi'
        ]);

        $path = $request->file('file')->store('temp', 'public');

        $temp = TempMedia::create([
            'path' => $path,
            'original_name' => $request->file('file')->getClientOriginalName(),
            'id_user' => Auth::id()
        ]);

        return response()->json([
            'id' => $temp->id,
            'url' => asset('storage/'.$path),
            'name' => $temp->original_name
        ]);
    }

    public function destroy(TempMedia $tempMedia){
        Gate::authorize('delete', $tempMedia);

        Storage::disk('public')->delete($tempMedia->path);
        $tempMedia->delete();

        return response()->noContent();
    }

}
