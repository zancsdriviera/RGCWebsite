<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HomepageContent;
use App\Services\ImageKitService;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminHomepageController extends Controller
{
    public function index()
    {
        $homepage = HomepageContent::first() ?? new HomepageContent();

        if (!is_array($homepage->dynamic_carousels)) {
            $homepage->dynamic_carousels = [];
        }

        return view('admin.admin_homepage', compact('homepage'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'headline'          => 'nullable|string|max:255',
            'subheadline'       => 'nullable|string',
            'carousel1'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'carousel2'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'carousel3'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'carousel4'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'carousel5'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:20480',
            'carousel1Caption'  => 'nullable|string',
            'carousel2Caption'  => 'nullable|string',
            'carousel3Caption'  => 'nullable|string',
            'carousel4Caption'  => 'nullable|string',
            'carousel5Caption'  => 'nullable|string',
            'card1_title'       => 'nullable|string|max:255',
            'card2_title'       => 'nullable|string|max:255',
            'card3_title'       => 'nullable|string|max:255',
            'card1_image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'card2_image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
            'card3_image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:10240',
        ]);

        $homepage = HomepageContent::firstOrNew(['id' => 1]);

    // Handle static images using ImageKit
    $imageFields = [
        'carousel1', 'carousel2', 'carousel3', 'carousel4', 'carousel5',
        'card1_image', 'card2_image', 'card3_image',
    ];

    $imagesToDelete = [];

    foreach ($imageFields as $field) {
        if ($request->hasFile($field)) {
            $oldImage = $homepage->{$field};

            $folder = match ($field) {
                'carousel1', 'carousel2', 'carousel3' => 'homepage/carousel/main',
                'carousel4', 'carousel5' => 'homepage/carousel/courses',
                default => 'homepage/cards',
            };

            // Upload replacement first
            $uploadedImage = app(ImageKitService::class)->upload(
                $request->file($field),
                $folder
            );

            $validated[$field] = $uploadedImage['url'];

            // Remember old image for deletion after database save
            if ($oldImage && $oldImage !== $uploadedImage['url']) {
                $imagesToDelete[] = $oldImage;
            }
        } else {
            $validated[$field] = $homepage->{$field};
        }
    }

        // ── Preserve dynamic carousels exactly as they are ──────────────────
        // Dynamic carousels are managed exclusively via AJAX (saveDynamicCarousel /
        // removeDynamicCarousel). The main Save Changes form must never touch them.
        $validated['dynamic_carousels'] = $homepage->dynamic_carousels ?? [];

        $homepage->fill($validated)->save();

        // Delete previous images only after the database saves successfully
        $imageKit = app(ImageKitService::class);

        foreach (array_unique($imagesToDelete) as $oldImage) {
            if (Str::startsWith($oldImage, ['http://', 'https://'])) {
                $imageKit->deleteByUrl($oldImage);
            } elseif (Storage::disk('public')->exists($oldImage)) {
                Storage::disk('public')->delete($oldImage);
            }
        }

        return back()->with('success', 'Homepage updated successfully!');
    }

    /**
     * AJAX: Save (create or update) a dynamic carousel item.
     */
    public function saveDynamicCarousel(Request $request)
    {
        try {
            $request->validate([
                'image'          => 'nullable|mimes:jpg,jpeg,png,webp,mp4,mov,avi,webm|max:307200',
                'existing_image' => 'nullable|string',
                'caption'        => 'nullable|string|max:255',   // no longer required
                'mode'           => 'required|in:create,update',
                'id'             => 'nullable|integer',
            ]);

            $homepage = HomepageContent::firstOrNew([]);

            $dynamic = $homepage->dynamic_carousels ?? [];
            if (!is_array($dynamic)) {
                $dynamic = [];
            }

            $imgPath = $request->existing_image;
        $oldImgPath = null;

        // Identify the previous image when updating an existing carousel
        if ($request->mode === 'update') {
            $id = (int) $request->id;

            foreach ($dynamic as $item) {
                if (is_array($item) && (int) ($item['id'] ?? 0) === $id) {
                    $oldImgPath = $item['image'] ?? null;
                    break;
                }
            }

            if ($oldImgPath === null) {
                return response()->json([
                    'success' => false,
                    'message' => 'Carousel not found for update.',
                ]);
            }
        }

            if ($request->hasFile('image')) {
    $file     = $request->file('image');
    $mimeType = $file->getMimeType();

    // Keep videos in Laravel public storage
    if (str_starts_with($mimeType, 'video/')) {
        $imgPath = $file->store('homepage/videos', 'public');
    } else {
        // Upload images to ImageKit
        $uploadedImage = app(ImageKitService::class)->upload(
    $file,
    'homepage/carousel/dynamic'
);

        $imgPath = $uploadedImage['url'];
    }
}

            if ($request->mode === 'create') {
                $maxId = 0;
                foreach ($dynamic as $item) {
                    $itemId = is_array($item) ? ($item['id'] ?? 0) : 0;
                    if ($itemId > $maxId) $maxId = $itemId;
                }
                $id = $maxId + 1;

                $dynamic[] = [
                    'id'      => $id,
                    'image'   => $imgPath,
                    'caption' => $request->caption ?? '',
                ];
            } else {
                $id      = (int) $request->id;
                $updated = false;

                foreach ($dynamic as &$item) {
                    if (is_array($item) && ($item['id'] ?? 0) == $id) {
                        $item['image']   = $imgPath ?: ($item['image'] ?? '');
                        $item['caption'] = $request->caption ?? '';
                        $updated         = true;
                        break;
                    }
                }

                if (!$updated) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Carousel not found for update',
                    ]);
                }
            }

            $homepage->dynamic_carousels = $dynamic;
            $homepage->save();

            // Delete previous image only after the replacement is saved
            if ($oldImgPath && $oldImgPath !== $imgPath) {  
                $imageKit = app(ImageKitService::class);

                if (Str::startsWith($oldImgPath, ['http://', 'https://'])) {
                    $imageKit->deleteByUrl($oldImgPath);
                } elseif (Storage::disk('public')->exists($oldImgPath)) {
                    Storage::disk('public')->delete($oldImgPath);
                }
            }

            // Detect whether the saved file is a video so the blade can render it correctly
            $isVideo = false;
            if ($imgPath) {
                $ext     = strtolower(pathinfo($imgPath, PATHINFO_EXTENSION));
                $isVideo = in_array($ext, ['mp4', 'mov', 'avi', 'webm']);
            }

            return response()->json([
                'success' => true,
                'message' => 'Carousel saved successfully.',
                'data'    => [
                    'id'      => $id,
                    'image'   => $imgPath,
                    'is_video'=> $isVideo,
                ],
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * AJAX: Remove a dynamic carousel item.
     */
    public function removeDynamicCarousel(Request $request)
    {
        try {
            $request->validate(['id' => 'required']);

            $homepage = HomepageContent::first();

            if (!$homepage) {
                return response()->json(['success' => false, 'message' => 'No homepage found']);
            }

            $dynamic = $homepage->dynamic_carousels ?? [];
            if (!is_array($dynamic)) {
                $dynamic = [];
            }

            $id = (int) $request->id;
            $newDynamic = [];
            $removedImage = null;

            foreach ($dynamic as $item) {
                if (is_array($item) && (int) ($item['id'] ?? 0) === $id) {
                    $removedImage = $item['image'] ?? null;
                } else {
                    $newDynamic[] = $item;
                }
            }

            $homepage->dynamic_carousels = $newDynamic;
            $homepage->save();

            // Delete the removed image only after saving the updated carousel list
            if ($removedImage) {
                $imageKit = app(ImageKitService::class);

                if (Str::startsWith($removedImage, ['http://', 'https://'])) {
                    $imageKit->deleteByUrl($removedImage);
                } elseif (Storage::disk('public')->exists($removedImage)) {
                    Storage::disk('public')->delete($removedImage);
                }
            }

            return response()->json([
                'success' => true,
                'message' => 'Carousel removed successfully',
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}