<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\MediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(MediaService $media): View
    {
        return view('admin.media.index', [
            'images' => $media->listImages(),
            'adminPageTitle' => __('admin.media.title') !== 'admin.media.title' ? __('admin.media.title') : 'Medias',
            'nav' => 'products',
        ]);
    }

    public function store(Request $request, MediaService $media): RedirectResponse
    {
        $request->validate([
            'file' => ['required', 'file', 'max:8192'],
        ]);

        $media->storeUpload($request->file('file'));

        return back()->with('info', __('admin.common.save'));
    }
}
