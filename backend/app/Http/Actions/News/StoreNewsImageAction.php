<?php

namespace App\Http\Actions\News;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class StoreNewsImageAction
{
    /**
     * Store an uploaded news image and return its public path.
     */
    public function execute(UploadedFile $file): string
    {
        $directory = public_path('images/news/uploads');

        File::ensureDirectoryExists($directory);

        $extension = $file->getClientOriginalExtension() ?: $file->extension();
        $name = 'news_'.Str::random(20).'.'.$extension;

        $file->move($directory, $name);

        return '/images/news/uploads/'.$name;
    }
}
