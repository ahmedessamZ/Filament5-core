<?php

namespace App\Traits;

use App\Models\Video;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait HasVideos
{
    public function videos(): MorphMany
    {
        return $this->morphMany(Video::class, 'videoable');
    }

    public function video(): ?Video
    {
        return $this->videos()->first();
    }

    public function hasVideo(): bool
    {
        return $this->videos()->exists();
    }

    public function getVideoUrl(): ?string
    {
        $video = $this->video();
        return $video ? $video->file_url : null;
    }

    public function uploadVideo(UploadedFile $file, array $attributes = []): Video
    {
        \Log::info('UploadVideo trait method called', [
            'file_name' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'attributes' => $attributes
        ]);

        // Create unique filename
        $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
        $path = 'videos/' . $filename;

        \Log::info('Generated video path', ['filename' => $filename, 'path' => $path]);

        // Store the file
        $storedPath = $file->storeAs('videos', $filename, 'public');
        \Log::info('File stored', ['stored_path' => $storedPath]);

        // Get file information
        $fileSize = $file->getSize();
        $mimeType = $file->getMimeType();

        // Create video record
        $videoData = array_merge([
            'file_name' => $filename,
            'file_path' => $path,
            'file_size' => $fileSize,
            'mime_type' => $mimeType
        ], $attributes);

        \Log::info('Creating video record', ['video_data' => $videoData, 'model' => get_class($this), 'model_id' => $this->id]);

        $video = $this->videos()->create($videoData);
        
        \Log::info('Video record created', ['video_id' => $video->id, 'video' => $video->toArray()]);

        return $video;
    }

    public function replaceVideo(UploadedFile $file, array $attributes = []): Video
    {
        // Delete existing videos
        $this->deleteAllVideos();
        
        // Upload new video
        return $this->uploadVideo($file, $attributes);
    }

    public function deleteVideo(Video $video): bool
    {
        // Delete file from storage
        if (Storage::disk('public')->exists($video->file_path)) {
            Storage::disk('public')->delete($video->file_path);
        }

        // Delete thumbnail if exists
        if ($video->thumbnail_path && Storage::disk('public')->exists($video->thumbnail_path)) {
            Storage::disk('public')->delete($video->thumbnail_path);
        }

        // Delete record
        return $video->delete();
    }

    public function deleteAllVideos(): void
    {
        foreach ($this->videos as $video) {
            $this->deleteVideo($video);
        }
    }

}