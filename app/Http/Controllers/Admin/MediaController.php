<?php

namespace App\Http\Controllers\Admin;

use App\Models\Media;
use App\Services\ImageService;
use Illuminate\Http\Request;

class MediaController extends AdminController
{
    public function index()
    {
        return view('admin.media.index', ['items' => Media::latest()->paginate(24)]);
    }

    public function store(Request $request, ImageService $images)
    {
        $request->validate([
            'file' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192', 'dimensions:min_width=400,min_height=300'],
            'alt' => ['required', 'string', 'max:200'],
        ]);
        $images->store($request->file('file'), $request->input('alt'));

        return back()->with('status', 'Image uploaded, resized and converted to WebP.');
    }

    public function update(Request $request, Media $media)
    {
        $media->update($request->validate(['alt' => ['required', 'string', 'max:200']]));

        return back()->with('status', 'Alt text saved.');
    }

    public function destroy(Media $media)
    {
        if ($media->isInUse()) {
            return back()->withErrors(['delete' => 'That image is still used on the site. Replace it there first.']);
        }
        $media->delete(); // the files stay until it is deleted from the Trash

        return back()->with('status', 'Image moved to the Trash.');
    }
}
