<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePhotoRequest;
use App\Http\Requests\UpdatePhotoRequest;
use App\Models\Photo;
use App\Support\ImageInfo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function index()
    {
        $disk = Storage::disk(config('eloquent-image.disk'));
        $files = $disk->files('photos');

        return view('image', [
            'photos' => Photo::latest('id')->get(),
            'files' => count($files),
            'filesSize' => array_sum(array_map($disk->size(...), $files)),
        ]);
    }

    public function store(StorePhotoRequest $request)
    {
        config($request->imageConfig());

        $photo = Photo::create($request->safe()->only('title'));
        $this->upload($photo, $request->file('photo'));

        return back()
            ->withInput($request->safe()->only('format', 'quality', 'max_width'))
            ->with('uploaded', $photo->id);
    }

    /**
     * A POST, not a PUT: PHP only reads uploaded files from POST requests.
     */
    public function update(UpdatePhotoRequest $request, Photo $photo)
    {
        config($request->imageConfig());

        $oldPath = $photo->image;
        $this->upload($photo, $request->file('photo'));

        // The package already deleted the old file.
        return back()->with('uploaded', $photo->id)->with('replaced', $oldPath);
    }

    public function destroyImage(Photo $photo)
    {
        $photo->deleteImage();

        return back();
    }

    public function destroy(Photo $photo)
    {
        // The HasImage trait deletes the file with the model.
        $photo->delete();

        return back();
    }

    protected function upload(Photo $photo, UploadedFile $file): void
    {
        $original = ImageInfo::ofUpload($file);   // read it before the package changes it

        $photo->uploadImage($file);              // all the package needs

        // Demo only: remember both versions for the before and after table.
        $stored = ImageInfo::ofStored($photo->image);
        $photo->update([
            'original_size' => $original['size'], 'original_type' => $original['type'],
            'original_width' => $original['width'], 'original_height' => $original['height'],
            'stored_size' => $stored['size'], 'stored_type' => $stored['type'],
            'stored_width' => $stored['width'], 'stored_height' => $stored['height'],
        ]);
    }
}
