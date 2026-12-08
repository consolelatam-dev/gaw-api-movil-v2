<?php

namespace App\Http\Controllers;

use App\Version\CommitDesplegado;

class VersionController extends Controller
{
    public function index(CommitDesplegado $commitDesplegado)
    {
        return view('layouts.version.index', [
            'version' => config('version.numero'),
            'commit' => $commitDesplegado->corto(),
        ]);
    }
}
