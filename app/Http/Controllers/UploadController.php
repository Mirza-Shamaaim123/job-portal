<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UploadController extends Controller
{
    //
    public function store(Request $request){
         if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time().'_'.$file->getClientOriginalName();
            $file->storeAs('uploads', $filename, 'public'); // storage/app/public/uploads

            return response()->json([
                'status' => true,
                'message' => 'File uploaded successfully!',
                'file_name' => $filename
            ]);
        }

        return response()->json(['status' => false, 'message' => 'No file uploaded.']);

    }
}
