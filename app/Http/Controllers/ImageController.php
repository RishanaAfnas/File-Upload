<?php

namespace App\Http\Controllers;

use App\Models\Upload;
use Illuminate\Http\Request;

class ImageController extends Controller
{
    public function index()
    {
        return view('files.index'); 
    }
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $originalName = $file->getClientOriginalName();
            $safeName = str_replace(' ', '_', $originalName);
            $filename = time() . '_' . $safeName;

            // Store in public disk (storage/app/public/uploads)
            $filePath = $file->storeAs('uploads', $filename, 'public');

            // For database record
            $publicPath = 'storage/uploads/' . $filename;

            Upload::create([
                'filename' => $filename,
                'filepath' => $publicPath, 
            ]);

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }


    // Return all uploaded images
    public function list()
    {
        $images = Upload::latest()->get();

        return response()->json(['images' => $images]);
    }
}
