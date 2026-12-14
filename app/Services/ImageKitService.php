<?php

namespace App\Services;

use ImageKit\ImageKit;
use Illuminate\Http\UploadedFile;
use RuntimeException;
use App\Models\ImageKitFile;

class ImageKitService
{
    protected ImageKit $imageKit;

    public function __construct()
    {
        $this->imageKit = new ImageKit(
            config('services.imagekit.public_key'),
            config('services.imagekit.private_key'),
            config('services.imagekit.url_endpoint')
        );
    }

    public function upload(UploadedFile $file, string $folder = 'about_us'): array
    {
        $fileContents = file_get_contents($file->getRealPath());

        if ($fileContents === false) {
            throw new RuntimeException('Unable to read the uploaded image.');
        }

        $content = base64_encode($fileContents);

        $response = $this->imageKit->uploadFile([
            'file' => $content,
            'fileName' => $file->hashName(),
            'folder' => '/' . trim($folder, '/'),
            'useUniqueFileName' => true,
        ]);

        $result = $response->result ?? null;

        if (!$result || empty($result->url)) {
            throw new RuntimeException('ImageKit image upload failed.');
        }

        $fileId = $result->fileId ?? null;

        if (!$fileId) {
            throw new RuntimeException('ImageKit did not return a file ID.');
        }

        ImageKitFile::create([
            'file_id' => $fileId,
            'url' => $result->url,
            'folder' => trim($folder, '/'),
        ]);

        return [
            'url' => $result->url,
            'file_id' => $fileId,
        ];
    }
    public function delete(string $fileId)
    {
        if (trim($fileId) === '') {
            throw new RuntimeException('ImageKit file ID is required for deletion.');
        }

        return $this->imageKit->deleteFile($fileId);
    }
    public function deleteByUrl(?string $url): void
    {
        if (!$url) {
            return;
        }

        $endpoint = rtrim(config('services.imagekit.url_endpoint'), '/');

        // Only delete URLs belonging to our ImageKit account
        if (!$endpoint || !str_starts_with($url, $endpoint . '/')) {
            return;
        }

        // Find the tracked ImageKit file
        $image = ImageKitFile::where('url', $url)->first();

        if (!$image) {
            return;
        }

        // Delete from ImageKit first
        $this->delete($image->file_id);

        // Remove its tracking record
        $image->delete();
    }
}
