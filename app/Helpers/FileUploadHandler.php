<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class FileUploadHandler {
    private $storageDisk = 'do_spaces';

    public function upload(UploadedFile $file) {
        $extension = $file->extension();
        $mimeType = $file->getMimeType();
        $path = Storage::disk($this->storageDisk)->putFileAs(env('FILE_DIRECTORY'), $file, time().'.'.$extension);

        if(!$path) return false;
        return true;
    }

    public function download() {
        $path = env('FILE_DIRECTORY').'/1701205026.png';
        $file = Storage::disk($this->storageDisk)->get($path);
        return $file;
    }
}