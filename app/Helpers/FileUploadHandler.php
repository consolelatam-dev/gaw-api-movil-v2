<?php

namespace App\Helpers;


use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class FileUploadHandler {
    public function upload(UploadedFile $file) {
        $extension = $file->extension();
        $mimeType = $file->getMimeType();
        $path = Storage::disk('do_spaces')->putFileAs('uploads', $file, time().'.'.$extension);
        dd($path);
    }

    public function download() {
        $file = Storage::disk('do_spaces')->get('uploads/file_name.extension');
        $headers = [
            'Content-Type' => 'aplication/pdf',
        ];
        return response($file, 200, $headers);
    }
}