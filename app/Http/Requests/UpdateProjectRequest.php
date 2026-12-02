<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $projectId = is_object($this->route('project')) ? $this->route('project')->id : $this->route('project');

        return [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:projects,slug,'.$projectId,
            'category_id' => 'required|exists:categories,id',
            'location' => 'required|string|max:255',
            'latitude' => ['nullable', 'numeric', 'between:-90,90', 'required_with:longitude'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180', 'required_with:latitude'],
            'google_maps_url' => ['nullable', 'url', 'max:2048', 'regex:/^https?:\/\//i'],
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|extensions:jpg,jpeg,png,webp|max:5120',
            'status' => 'required|in:Completed,Ongoing',
            'client' => 'nullable|string|max:255',
            'year' => 'nullable|string|max:255',
            'building_area' => 'nullable|string|max:255',
            'land_area' => 'nullable|string|max:255',
            'execution_team' => 'nullable|string|max:255',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'has_facilities' => 'boolean',
            'facilities' => 'nullable|array|max:8',
            'facilities.*.icon' => 'nullable|string|max:50',
            'facilities.*.label' => 'nullable|array',
            'facilities.*.label.en' => 'nullable|string|max:100',
            'facilities.*.label.id' => 'nullable|string|max:100',
            'facilities.*.label.es' => 'nullable|string|max:100',
            'facilities.*.label.ru' => 'nullable|string|max:100',
            'translations' => 'nullable|array',
            'translations.*.title' => 'nullable|string|max:255',
            'translations.*.description' => 'nullable|string',
            'translations.*.meta_title' => 'nullable|string|max:255',
            'translations.*.meta_description' => 'nullable|string',
            'is_for_sale_or_rent' => 'boolean',
            'property_type' => [
                'nullable',
                'string',
                'in:Rent,Sale,Investment',
                Rule::requiredIf(fn () => $this->boolean('is_for_sale_or_rent')),
            ],
            'price' => 'nullable|numeric|min:0|max:9999999999999.99',
            'roi_estimation' => [
                'nullable',
                'string',
                'max:65535',
                Rule::requiredIf(function () {
                    return $this->boolean('is_for_sale_or_rent') && in_array($this->input('property_type'), ['Sale', 'Investment'], true);
                }),
            ],
            'gallery_images' => 'nullable|array|max:10',
            'gallery_images.*' => 'image|mimes:jpeg,png,jpg,webp|extensions:jpg,jpeg,png,webp|max:10240',
            'temp_gallery_images' => 'nullable|array|max:10',
            'temp_gallery_images.*' => [
                'required',
                'string',
                'max:255',
                'starts_with:projects/temp-gallery/',
                function ($attribute, $value, $fail) {
                    $filename = basename(str_replace('\\', '/', (string) $value));
                    if (! Storage::disk('public')->exists('projects/temp-gallery/'.$filename)) {
                        $fail("Temporary gallery photo [{$filename}] does not exist or has expired.");
                    }
                },
            ],
            'gallery_videos' => 'nullable|array',
            'gallery_videos.*' => ['nullable', 'string', 'url', 'regex:/^https?:\/\/((www|m)\.)?(youtube\.com\/(watch\?.*v=|embed\/|shorts\/|live\/)|youtu\.be\/)[\w\-]+/i'],
            'video_key' => [
                'nullable',
                'string',
                'max:255',
                'starts_with:projects/videos/',
                function ($attribute, $value, $fail) {
                    try {
                        if (! Storage::disk('r2')->exists((string) $value)) {
                            $fail("Video showcase [{$value}] does not exist on Cloudflare R2 or failed to upload.");
                        }
                    } catch (\Throwable $e) {
                        // If storage is unreachable or in non-configured dev, allow if formatted properly
                    }
                },
            ],
            'video_file_size' => 'nullable|integer|min:1|max:52428800',
            'video_mime_type' => 'nullable|string|in:video/mp4,video/webm',
            'nearby_places_present' => 'nullable|boolean',
            'nearby_places' => 'nullable|array|max:8',
            'nearby_places.*.category' => ['required', Rule::in(array_keys(config('nearby.categories')))],
            'nearby_places.*.name' => 'required|string|max:150',
            'nearby_places.*.distance_meters' => 'nullable|integer|min:0|max:1000000',
            'nearby_places.*.travel_time_minutes' => 'nullable|integer|min:0|max:600',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('gallery_videos') && is_array($this->gallery_videos)) {
            $normalizedVideos = [];
            foreach ($this->gallery_videos as $video) {
                if (is_string($video)) {
                    $video = trim($video);
                    if ($video !== '' && ! preg_match('/^https?:\/\//i', $video)) {
                        $video = 'https://'.$video;
                    }
                }
                $normalizedVideos[] = $video;
            }
            $this->merge(['gallery_videos' => $normalizedVideos]);
        }

        $this->normalizeNearbyPlaces();
    }

    /**
     * Drop empty repeatable rows and make the section clearable when the admin
     * removes every nearby place from the form.
     */
    protected function normalizeNearbyPlaces(): void
    {
        if ($this->boolean('nearby_places_present') && ! $this->has('nearby_places')) {
            $this->merge(['nearby_places' => []]);
        }

        if (! $this->has('nearby_places') || ! is_array($this->nearby_places)) {
            return;
        }

        $places = collect($this->nearby_places)
            ->filter(fn ($place) => is_array($place) && filled($place['name'] ?? null))
            ->map(function (array $place) {
                foreach (['distance_meters', 'travel_time_minutes'] as $key) {
                    if (($place[$key] ?? '') === '') {
                        $place[$key] = null;
                    }
                }

                return $place;
            })
            ->values()
            ->all();

        $this->merge(['nearby_places' => $places]);
    }

    public function messages(): array
    {
        return [
            'image.uploaded' => 'Main photo failed to upload. Use a photo up to 5 MB and make sure the server upload limit allows it.',
            'image.image' => 'Main photo must be a valid image.',
            'image.mimes' => 'Main photo format must be JPG, PNG, or WEBP.',
            'image.extensions' => 'Main photo extension must be .jpg, .jpeg, .png, or .webp.',
            'image.max' => 'Main photo may not be greater than 5 MB.',
            'property_type.required' => 'Please select a property offer type when property promotion is enabled.',
            'property_type.in' => 'Selected property offer type is invalid.',
            'roi_estimation.required' => 'The ROI estimation / profit details field is required when the property offer is for Sale or Investment.',
            'gallery_images.max' => 'Gallery may not contain more than 10 photos.',
            'gallery_images.*.uploaded' => 'Gallery photo failed to upload. Each gallery photo may not be greater than 10 MB and the server upload limit must allow 10 MB files.',
            'gallery_images.*.image' => 'Gallery file must be a valid image.',
            'gallery_images.*.mimes' => 'Gallery photo format must be JPG, PNG, or WEBP.',
            'gallery_images.*.extensions' => 'Gallery photo extension must be .jpg, .jpeg, .png, or .webp.',
            'gallery_images.*.max' => 'Each gallery photo may not be greater than 10 MB.',
            'gallery_videos.*.url' => 'Video link must be a valid URL.',
            'gallery_videos.*.regex' => 'Video link must be a valid YouTube URL (e.g. youtube.com/watch?v=... or youtu.be/...).',
            'video_key.starts_with' => 'Invalid video key format.',
            'video_file_size.max' => 'Video file size may not exceed 50 MB.',
            'video_mime_type.in' => 'Supported video formats are MP4 and WebM.',
            'latitude.required_with' => 'Latitude is required when longitude is filled.',
            'longitude.required_with' => 'Longitude is required when latitude is filled.',
            'latitude.between' => 'Latitude must be between -90 and 90.',
            'longitude.between' => 'Longitude must be between -180 and 180.',
            'google_maps_url.url' => 'The Google Maps link must be a valid URL.',
            'google_maps_url.regex' => 'The Google Maps link must start with http:// or https://.',
            'nearby_places.max' => 'You may add up to 8 nearby places per project.',
            'nearby_places.*.name.required' => 'Each nearby place needs a name.',
            'nearby_places.*.category.in' => 'One of the selected nearby categories is invalid.',
            'nearby_places.*.distance_meters.integer' => 'Nearby distance must be a whole number in meters.',
            'nearby_places.*.travel_time_minutes.integer' => 'Travel time must be a whole number in minutes.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $project = $this->route('project');
            $uploadedImages = $this->file('gallery_images', []);
            $tempImages = $this->input('temp_gallery_images', []);
            $videoUrls = array_filter($this->input('gallery_videos', []), fn ($v) => ! empty(trim((string) $v)));
            $hasR2Video = ! empty($this->input('video_key'));
            $totalNewVideoCount = count($videoUrls) + ($hasR2Video ? 1 : 0);

            if (! ($project instanceof Project)) {
                $project = Project::find($project);
            }

            if (! $project) {
                return;
            }

            $currentCount = $project->images()->count();
            $newCount = count($uploadedImages) + count($tempImages) + $totalNewVideoCount;

            if ($currentCount + $newCount > 10) {
                $message = $totalNewVideoCount > 0
                    ? "Gallery may not contain more than 10 total items (photos and videos combined) per project. Currently has {$currentCount} items."
                    : 'Gallery may not contain more than 10 photos per project.';

                $validator->errors()->add('gallery_images', $message);
                if ($totalNewVideoCount > 0) {
                    $validator->errors()->add('gallery_videos', $message);
                }
            }
        });
    }
}
