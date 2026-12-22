<?php

namespace App\Helpers;

use Directory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;

class FileUploadHandler {
    private $maxFileSizeInBytes;
    private $storageDisk;
    private $uploadedFilePath;

    public function __construct()
    {
        $this->maxFileSizeInBytes = 10000000;  
        $this->storageDisk = 'do_spaces';
        $this->uploadedFilePath = '';
    }

    public function upload(string $pathDirectory, UploadedFile $file, string $visibility = 'public')
    {
        $directory = $pathDirectory;
        $fileName = $this->getFileNameWithFormat($file->getClientOriginalName());
        if(empty($fileName)) {
            return false;
        }

        $this->uploadedFilePath = Storage::disk($this->storageDisk)->putFileAs($directory, $file, $fileName, $visibility);

        if(!$this->uploadedFilePath) {
            return false;
        }

        return true;
    }

    public function download()
    {
        $path = env('FILE_DIRECTORY').'/1701205026.png';
        $file = Storage::disk($this->storageDisk)->get($path);
        return $file;
    }

    public function listFiles($directory)
    {
        return Storage::disk($this->storageDisk)->files($directory);
    }

    public function deleteFile($filePath)
    {
        return Storage::disk($this->storageDisk)->delete($filePath);
    }
    
    private function getFileNameWithFormat($fileNameWithExtension) 
    {
        if(is_null($fileNameWithExtension) || empty($fileNameWithExtension)) {
            return '';
        }
        
        $pointPosition = strrpos($fileNameWithExtension, '.');
        $extension = substr($fileNameWithExtension, $pointPosition);
        $fileNameWithOutExtension = substr($fileNameWithExtension, 0, $pointPosition);
        $fileName = str_replace(' ', '_', $fileNameWithOutExtension).'__'.time().$extension;
        return $fileName;
    }

    public function maxFileSize()
    {
        return $this->maxFileSizeInBytes;
    }

    public function uploadedFilePath()
    {
        return $this->uploadedFilePath;
    }
}