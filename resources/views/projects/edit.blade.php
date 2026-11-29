@extends('layouts.vertical', ['title' => 'Edit Project'])

@section('css')
    @include('projects.partials.location-nearby-css')
@endsection

@section('content')
    @include('layouts.partials/page-title', ['subtitle' => 'CMS SJA', 'title' => 'Edit Project'])

    @if ($errors->any())
        <div id="global-error-banner" class="mb-5 rounded-lg border border-rose-500/20 bg-rose-500/10 p-4 text-rose-700 dark:text-rose-400 shadow-sm animate-in fade-in">
            <div class="flex items-start gap-3">
                <div class="rounded-full bg-rose-500/20 p-2 text-rose-600 dark:text-rose-400 shrink-0 mt-0.5">
                    <i data-lucide="alert-circle" class="size-5"></i>
                </div>
                <div class="flex-1 text-sm">
                    <h6 class="font-semibold text-rose-800 dark:text-rose-300 text-base mb-1">
                        There are {{ $errors->count() }} form validation errors:
                    </h6>
                    <ul class="list-disc list-inside space-y-1 text-xs text-rose-700 dark:text-rose-300">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <p class="mt-2 text-xs text-rose-600/80 dark:text-rose-400/80">
                        Please review and correct the marked fields below before saving again.
                    </p>
                </div>
            </div>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h6 class="card-title text-base font-semibold text-default-800">Edit Project Form</h6>
        </div>
        <div class="card-body">
            <form id="project-form" method="POST" action="{{ route('projects.update', $project->id) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Project Name -->
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="title">Project Name <span class="text-danger">*</span></label>
                        <input class="form-input" id="title" name="title" value="{{ old('title', $project->title) }}" placeholder="e.g. Modern Tropical Villa" type="text" required />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <!-- Slug -->
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="slug">Slug URL (SEO) <span class="text-danger">*</span></label>
                        <input class="form-input" id="slug" name="slug" value="{{ old('slug', $project->slug) }}" placeholder="e.g. modern-tropical-villa" type="text" required />
                        <p class="text-xs text-default-400 mt-1">Generated automatically when typing the project name (can be edited manually if needed).</p>
                        <x-input-error :messages="$errors->get('slug')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Location -->
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="location">Project Location <span class="text-danger">*</span></label>
                        <input class="form-input" id="location" name="location" value="{{ old('location', $project->location) }}" placeholder="e.g. Canggu, Bali" type="text" required />
                        <x-input-error :messages="$errors->get('location')" class="mt-2" />
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="status">Project Status <span class="text-danger">*</span></label>
                        <select class="form-input" id="status" name="status" required>
                            <option value="Ongoing" {{ old('status', $project->status) === 'Ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="Completed" {{ old('status', $project->status) === 'Completed' ? 'selected' : '' }}>Completed</option>
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Category Selection -->
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="category_id">Project Category <span class="text-danger">*</span></label>
                        <select class="form-input" id="category_id" name="category_id" required>
                            <option value="" disabled>Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $project->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    <!-- Client Name -->
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="client">Client Name</label>
                        <input class="form-input" id="client" name="client" value="{{ old('client', $project->client) }}" placeholder="e.g. Private Owner / PT. Developer" type="text" />
                        <x-input-error :messages="$errors->get('client')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Year -->
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="year">Year of Completion</label>
                        <input class="form-input" id="year" name="year" value="{{ old('year', $project->year) }}" placeholder="e.g. 2025 or Ongoing" type="text" />
                        <x-input-error :messages="$errors->get('year')" class="mt-2" />
                    </div>

                    <!-- Execution Team -->
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="execution_team">Execution Team</label>
                        <input class="form-input" id="execution_team" name="execution_team" value="{{ old('execution_team', $project->execution_team) }}" placeholder="e.g. SJA Bali Engineering Unit" type="text" />
                        <x-input-error :messages="$errors->get('execution_team')" class="mt-2" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Building Area -->
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="building_area">Building Area</label>
                        <input class="form-input" id="building_area" name="building_area" value="{{ old('building_area', $project->building_area) }}" placeholder="e.g. 450 sqm" type="text" />
                        <x-input-error :messages="$errors->get('building_area')" class="mt-2" />
                    </div>

                    <!-- Land Area -->
                    <div>
                        <label class="block font-medium text-default-900 text-sm mb-2" for="land_area">Land Area</label>
                        <input class="form-input" id="land_area" name="land_area" value="{{ old('land_area', $project->land_area) }}" placeholder="e.g. 800 sqm" type="text" />
                        <x-input-error :messages="$errors->get('land_area')" class="mt-2" />
                    </div>
                </div>

                <!-- Description -->
                <div>
                    <label class="block font-medium text-default-900 text-sm mb-2" for="description">Project Description <span class="text-danger">*</span></label>
                    <textarea class="form-input min-h-[150px]" id="description" name="description" placeholder="Write down the full description of the project..." required>{{ old('description', $project->description) }}</textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>

                <!-- Main Photo -->
                <div>
                    <label class="block font-medium text-default-900 text-sm mb-2" for="image">Replace Main Project Photo (Max: 2MB)</label>
                    @if ($project->image)
                        <div class="mb-3">
                            <p class="text-xs font-semibold text-default-500 mb-1.5">Current Photo:</p>
                            <img src="{{ asset('storage/projects/' . $project->image) }}" alt="{{ $project->title }}" class="h-24 w-36 object-cover rounded border border-default-200">
                        </div>
                    @endif
                    <input class="form-input p-1.5" id="image" name="image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" />
                    <p class="text-xs text-default-400 mt-1">Leave blank if you do not want to replace the project photo.</p>
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    @if ($errors->any())
                        <p class="text-xs text-amber-600 dark:text-amber-400 mt-1.5 flex items-center gap-1">
                            <i data-lucide="alert-triangle" class="size-3.5 inline"></i>
                            Please re-select the main image file if the form previously encountered a validation error (browser security policy).
                        </p>
                    @endif
                </div>

                <!-- SEO Image Studio Helper Callout -->
                <x-seo-image-studio-callout />

                <!-- Add Gallery Photos -->
                <div class="border-t border-default-200 pt-5">
                    <h6 class="text-sm font-semibold text-default-800 mb-4 flex items-center gap-1">
                        <i class="size-4" data-lucide="image"></i> Add Gallery Photos
                    </h6>
                    <div>
                        <!-- Native Drag and Drop Zone -->
                        <div id="gallery-dropzone" class="relative flex flex-col items-center justify-center p-8 border-2 border-dashed border-default-300 rounded-lg bg-default-50 hover:bg-default-100 transition-colors cursor-pointer group">
                            <input class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" id="gallery_images" name="gallery_images[]" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" multiple />

                            <div class="flex flex-col items-center pointer-events-none">
                                <i class="size-10 text-default-400 group-hover:text-primary transition-colors mb-3" data-lucide="upload-cloud"></i>
                                <p class="text-sm font-medium text-default-700">Drag & Drop your images here</p>
                                <p class="text-xs text-default-400 mt-1">or click to browse from your computer</p>
                            </div>
                        </div>

                        <!-- File Preview Area -->
                        <div id="gallery-preview" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-4 mt-4 hidden">
                            <!-- JS will inject previews here -->
                        </div>

                        <!-- Container for Old Uploaded Temporary Images (if validation failed) -->
                        <div id="persisted-temp-images-container">
                            @if(old('temp_gallery_images'))
                                @foreach(old('temp_gallery_images') as $tempImg)
                                    <input type="hidden" name="temp_gallery_images[]" value="{{ $tempImg }}" data-temp-path="{{ $tempImg }}">
                                @endforeach
                            @endif
                        </div>

                        <p class="text-xs text-default-400 mt-2">Upload additional photos to the gallery. Combined gallery quota: max 10 items (photos + videos). Up to 4MB each for photos, max resolution 4096×4096px. Format: JPG, PNG, WEBP.</p>
                        <div id="gallery-upload-errors" class="mt-2 bg-danger/10 text-danger border border-danger/20 rounded p-3 hidden"></div>

                        <!-- Fixed Validation Errors (Wildcard Array Loop) -->
                        @if($errors->hasAny(['gallery_images', 'gallery_images.*']))
                            <div class="mt-2 bg-danger/10 text-danger border border-danger/20 rounded p-3">
                                @if($errors->has('gallery_images'))
                                    <p class="text-sm flex items-center gap-1"><i class="size-4" data-lucide="alert-circle"></i> {{ $errors->first('gallery_images') }}</p>
                                @endif
                                @foreach($errors->get('gallery_images.*') as $messages)
                                    @foreach($messages as $message)
                                        <p class="text-sm flex items-center gap-1"><i class="size-4" data-lucide="alert-circle"></i> {{ $message }}</p>
                                    @endforeach
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Project Video Showcase (Direct Upload to Cloudflare R2) -->
                <div class="border-t border-default-200 pt-5">
                    @php
                        $existingR2Video = $project->images->where('type', 'video')->where('storage_disk', 'r2')->first();
                        $existingYoutubeVideo = $project->images->where('type', 'video')->where('storage_disk', '!=', 'r2')->first();
                    @endphp
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <h6 class="text-sm font-semibold text-default-800 flex items-center gap-1.5">
                                <i class="size-4 text-primary" data-lucide="video"></i> Project Video Showcase- Optional
                            </h6>
                            <p class="text-xs text-default-500 mt-0.5">Upload MP4 or WebM video (up to 50 MB). Videos are uploaded directly to Media Storage with zero egress fees.</p>
                        </div>
                    </div>

                    <!-- Video Upload Dropzone & Selection Area -->
                    <div id="video-dropzone-container" class="space-y-3 mt-3">
                        <input type="file" id="video-file-input" accept="video/mp4,video/webm" class="hidden">
                        <input type="hidden" name="video_key" id="submitted-video-key" value="{{ old('video_key') }}">
                        <input type="hidden" name="video_file_size" id="submitted-video-size" value="{{ old('video_file_size') }}">
                        <input type="hidden" name="video_mime_type" id="submitted-video-mime" value="{{ old('video_mime_type') }}">

                        <!-- Existing Active R2 Video Card (if project already has R2 video and no validation error re-submission) -->
                        @if($existingR2Video && !old('video_key'))
                            <div id="existing-r2-video-card" class="p-4 rounded-xl border border-default-200 bg-card space-y-3">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2.5 truncate max-w-[70%]">
                                        <div class="p-2 rounded-lg bg-primary/10 text-primary shrink-0">
                                            <i data-lucide="film" class="size-4"></i>
                                        </div>
                                        <div class="truncate">
                                            <div class="flex items-center gap-2">
                                                <p class="text-sm font-semibold text-default-900 truncate">Active Media Storage Video</p>
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-primary/15 text-primary border border-primary/20">Saved</span>
                                            </div>
                                            <p class="text-xs text-default-500">
                                                {{ $existingR2Video->file_size ? number_format($existingR2Video->file_size / (1024 * 1024), 1) . ' MB' : 'Compatible Format' }} • Zero-Egress CDN
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" id="replace-existing-video-btn" class="btn btn-sm border border-default-300 hover:bg-default-100 text-default-700 text-xs px-2.5 py-1 flex items-center gap-1 cursor-pointer">
                                            <i data-lucide="refresh-cw" class="size-3"></i> Change Video
                                        </button>
                                        <button type="button"
                                            class="dynamic-action-btn btn btn-sm border border-rose-300 hover:bg-rose-50 text-rose-600 text-xs px-2.5 py-1 flex items-center gap-1 cursor-pointer"
                                            data-hs-overlay="#dynamic-action-modal"
                                            data-action-url="{{ route('projects.gallery.delete', [$project, $existingR2Video->id]) }}"
                                            data-action-type="delete-gallery">
                                            <i data-lucide="trash-2" class="size-3"></i> Remove
                                        </button>
                                    </div>
                                </div>
                                <div class="relative rounded-lg overflow-hidden bg-black aspect-video max-h-56 flex items-center justify-center">
                                    <video src="{{ $existingR2Video->video_stream_url }}" controls playsinline preload="metadata" class="w-full h-full object-contain"></video>
                                </div>
                            </div>
                        @endif

                        <!-- Empty / Selection Dropzone -->
                        <div id="video-dropzone" class="border-2 border-dashed border-default-300 hover:border-primary/60 rounded-xl p-6 text-center cursor-pointer transition-colors bg-default-50/50 hover:bg-primary/5 flex flex-col items-center justify-center gap-2 {{ ($existingR2Video && !old('video_key')) || old('video_key') ? 'hidden' : '' }}">
                            <div class="p-3 rounded-full bg-primary/10 text-primary">
                                <i data-lucide="video" class="size-6"></i>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-default-800">Drag and drop your video file here, or <span class="text-primary font-semibold hover:underline">browse file</span></p>
                                <p class="text-xs text-default-500 mt-1">Format: MP4 (H.264/AAC), WebM • Maximum size 50 MB</p>
                            </div>
                        </div>

                        <!-- Video Selected / Replacement Preview Card -->
                        <div id="video-preview-card" class="p-4 rounded-xl border border-default-200 bg-card space-y-3 hidden">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-2.5 truncate max-w-[70%]">
                                    <div class="p-2 rounded-lg bg-primary/10 text-primary shrink-0">
                                        <i data-lucide="film" class="size-4"></i>
                                    </div>
                                    <div class="truncate">
                                        <p id="video-preview-name" class="text-sm font-semibold text-default-900 truncate">video.mp4</p>
                                        <p id="video-preview-meta" class="text-xs text-default-500">0 MB • Ready to save</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button type="button" id="video-change-btn" class="btn btn-sm border border-default-300 hover:bg-default-100 text-default-700 text-xs px-2.5 py-1 flex items-center gap-1 cursor-pointer">
                                        <i data-lucide="refresh-cw" class="size-3"></i> Change
                                    </button>
                                    <button type="button" id="video-remove-btn" class="btn btn-sm border border-rose-300 hover:bg-rose-50 text-rose-600 text-xs px-2.5 py-1 flex items-center gap-1 cursor-pointer">
                                        <i data-lucide="trash-2" class="size-3"></i> Cancel
                                    </button>
                                </div>
                            </div>

                            <!-- Native HTML5 Video Preview Container -->
                            <div class="relative rounded-lg overflow-hidden bg-black aspect-video max-h-56 flex items-center justify-center">
                                <video id="video-preview-player" controls playsinline class="w-full h-full object-contain"></video>
                            </div>
                        </div>

                        <!-- Fallback / Optional YouTube accordion -->
                        <div class="pt-2">
                            <button type="button" id="toggle-youtube-link-btn" class="text-xs text-default-500 hover:text-primary transition-colors flex items-center gap-1 cursor-pointer">
                                <i data-lucide="youtube" class="size-3.5 text-danger"></i>
                                <span id="youtube-link-toggle-label">+ Add alternative YouTube link instead of direct video upload</span>
                            </button>
                            <div id="youtube-link-section" class="mt-2.5 p-3 rounded-lg border border-default-200 bg-default-50/50 space-y-2 {{ old('gallery_videos.0', $existingYoutubeVideo?->video_url) ? '' : 'hidden' }}">
                                <label class="block text-xs font-medium text-default-700">YouTube Video Link (Alternative)</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-default-400">
                                        <i class="size-4 text-danger" data-lucide="youtube"></i>
                                    </span>
                                    <input type="url" name="gallery_videos[]" id="fallback-youtube-input" value="{{ old('gallery_videos.0', $existingYoutubeVideo?->video_url) }}" placeholder="https://www.youtube.com/watch?v=... or https://youtu.be/..." class="form-input youtube-url-input pl-9 text-sm">
                                </div>
                                <div class="youtube-preview-card hidden rounded-lg border border-default-200 bg-card p-2.5 text-xs flex items-center gap-3"></div>
                            </div>
                        </div>
                    </div>

                    @if ($errors->hasAny(['video_key', 'video_file_size', 'video_mime_type', 'gallery_videos', 'gallery_videos.*']))
                        <div class="mt-3 bg-danger/10 text-danger border border-danger/20 rounded p-3 text-xs space-y-1">
                            @foreach (['video_key', 'video_file_size', 'video_mime_type', 'gallery_videos'] as $errKey)
                                @if ($errors->has($errKey))
                                    <p class="flex items-center gap-1.5"><i class="size-4 shrink-0" data-lucide="alert-circle"></i> {{ $errors->first($errKey) }}</p>
                                @endif
                            @endforeach
                            @foreach ($errors->get('gallery_videos.*') as $messages)
                                @foreach ($messages as $message)
                                    <p class="flex items-center gap-1.5"><i class="size-4 shrink-0" data-lucide="alert-circle"></i> {{ $message }}</p>
                                @endforeach
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Promotion & Investment Features -->
                <div class="p-6 bg-default-50 border border-default-200 rounded-lg mt-6 mb-6">
                    <h3 class="text-lg font-bold text-default-900 mb-4">Promotion & Investment Features</h3>

                    <!-- Toggle Switch (Checkbox) -->
                    <div class="mb-4 flex items-center">
                        <input type="hidden" name="is_for_sale_or_rent" value="0">
                        @php
                            $isPromotionActive = session()->hasOldInput() ? (bool) old('is_for_sale_or_rent') : (bool) $project->is_for_sale_or_rent;
                        @endphp
                        <input type="checkbox" id="is_for_sale_or_rent" name="is_for_sale_or_rent" value="1"
                            class="w-5 h-5 text-primary rounded border-default-300 cursor-pointer" {{ $isPromotionActive ? 'checked' : '' }}>
                        <label for="is_for_sale_or_rent" class="ml-2 text-sm font-medium text-default-700 cursor-pointer">
                            Enable Property Promotion (Display Rent/Sale/Investment Price on Public Page)
                        </label>
                    </div>

                    <div id="promotion-fields-container" class="grid grid-cols-1 md:grid-cols-2 gap-4 {{ $isPromotionActive ? '' : 'hidden' }}">
                        <!-- Property Type -->
                        <div>
                            <label class="block text-sm font-medium text-default-700 mb-1" for="property_type">
                                Offer Type <span class="text-danger">*</span>
                            </label>
                            <select id="property_type" name="property_type"
                                class="form-input">
                                <option value="">-- Select Type --</option>
                                <option value="Sale" {{ old('property_type', $project->property_type) == 'Sale' ? 'selected' : '' }}>For Sale (Unit/Land)</option>
                                <option value="Investment" {{ old('property_type', $project->property_type) == 'Investment' ? 'selected' : '' }}>For Investment (Commercial Property)</option>
                                <option value="Rent" {{ old('property_type', $project->property_type) == 'Rent' ? 'selected' : '' }}>For Rent (Boarding House / Villa)</option>
                            </select>
                            <x-input-error :messages="$errors->get('property_type')" class="mt-1" />
                        </div>

                        <!-- Price -->
                        <div>
                            <label class="block text-sm font-medium text-default-700 mb-1" for="price">Price (IDR)</label>
                            <input type="number" id="price" name="price" placeholder="Example: 1500000" value="{{ old('price', (int)$project->price ?: '') }}"
                                class="form-input">
                            <span class="text-xs text-default-500">Numbers only without dots (e.g., 1500000)</span>
                            <x-input-error :messages="$errors->get('price')" class="mt-1" />
                        </div>

                        @php
                            $currentPropertyType = old('property_type', $project->property_type);
                            $isRoiVisible = $isPromotionActive && in_array($currentPropertyType, ['Sale', 'Investment']);
                            $isKosVisible = $isPromotionActive && $currentPropertyType === 'Rent';
                        @endphp

                        <!-- ROI Estimation -->
                        <div id="roi-estimation-wrapper" class="md:col-span-2 {{ $isRoiVisible ? '' : 'hidden' }}">
                            <label class="block text-sm font-medium text-default-700 mb-1" for="roi_estimation">
                                ROI Estimation / Profit Details <span class="text-danger">*</span>
                            </label>
                            <textarea id="roi_estimation" name="roi_estimation" rows="3"
                                placeholder="e.g. Projected ROI 12% per year with estimated payback period within 5-6 years."
                                class="form-input">{{ old('roi_estimation', $project->roi_estimation) }}</textarea>
                            <x-input-error :messages="$errors->get('roi_estimation')" class="mt-1" />
                        </div>

                        <!-- Rental / Kos-kosan Callout Info -->
                        <div id="kos-info-callout" class="md:col-span-2 {{ $isKosVisible ? '' : 'hidden' }}">
                            <div class="p-4 rounded-lg bg-primary/5 border border-primary/20 text-xs text-default-600 flex items-start gap-2.5">
                                <i class="size-4 text-primary shrink-0 mt-0.5" data-lucide="info"></i>
                                <div>
                                    <p class="font-semibold text-primary">Rental / Boarding House Information</p>
                                    <p class="mt-0.5 text-default-500">For boarding-house or rental properties, rental costs and room facilities are covered in the <strong>Project Description</strong>, so ROI estimation is not required and is disabled automatically.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @include('projects.partials.location-nearby-fields', ['nearbyPlaces' => $project->nearbyPlaces->toArray()])

                <!-- Indonesian Translation (Optional) -->
                <div class="border-t border-default-200 pt-5">
                    <h6 class="text-sm font-semibold text-default-800 mb-1 flex items-center gap-1">
                        <i class="size-4" data-lucide="languages"></i> Indonesian Translation (Optional)
                    </h6>
                    <p class="text-xs text-default-500 mb-4">Leave blank to use the English content as fallback.</p>
                    <div class="space-y-4">
                        <div>
                            <label class="block font-medium text-default-900 text-sm mb-2" for="translation_id_title">Title (Indonesian)</label>
                            <input class="form-input" id="translation_id_title" name="translation_id[title]" value="{{ old('translation_id.title', $project->translation('id')?->title) }}" placeholder="Indonesian project title..." type="text" />
                            <x-input-error :messages="$errors->get('translation_id.title')" class="mt-2" />
                        </div>
                        <div>
                            <label class="block font-medium text-default-900 text-sm mb-2" for="translation_id_description">Description (Indonesian)</label>
                            <textarea class="form-input min-h-[120px]" id="translation_id_description" name="translation_id[description]" placeholder="Indonesian project description...">{{ old('translation_id.description', $project->translation('id')?->description) }}</textarea>
                            <x-input-error :messages="$errors->get('translation_id.description')" class="mt-2" />
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block font-medium text-default-900 text-sm mb-2" for="translation_id_meta_title">Meta Title (Indonesian)</label>
                                <input class="form-input" id="translation_id_meta_title" name="translation_id[meta_title]" value="{{ old('translation_id.meta_title', $project->translation('id')?->meta_title) }}" placeholder="Indonesian SEO title..." type="text" />
                                <x-input-error :messages="$errors->get('translation_id.meta_title')" class="mt-2" />
                            </div>
                            <div>
                                <label class="block font-medium text-default-900 text-sm mb-2" for="translation_id_meta_description">Meta Description (Indonesian)</label>
                                <textarea class="form-input min-h-[80px]" id="translation_id_meta_description" name="translation_id[meta_description]" placeholder="Indonesian SEO description...">{{ old('translation_id.meta_description', $project->translation('id')?->meta_description) }}</textarea>
                                <x-input-error :messages="$errors->get('translation_id.meta_description')" class="mt-2" />
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search Engine Settings (SEO) -->
                <div class="border-t border-default-200 pt-5">
                    <h6 class="text-sm font-semibold text-default-800 mb-4 flex items-center gap-1">
                        <i class="size-4" data-lucide="globe"></i> Search Engine Optimization (SEO) - Optional
                    </h6>
                    <div class="space-y-4">
                        <div>
                            <label class="block font-medium text-default-900 text-sm mb-2" for="meta_title">Meta Title</label>
                            <input class="form-input" id="meta_title" name="meta_title" value="{{ old('meta_title', $project->meta_title) }}" placeholder="Custom search title..." type="text" />
                            <x-input-error :messages="$errors->get('meta_title')" class="mt-2" />
                        </div>
                        <div>
                            <label class="block font-medium text-default-900 text-sm mb-2" for="meta_description">Meta Description</label>
                            <textarea class="form-input min-h-[80px]" id="meta_description" name="meta_description" placeholder="Short search description for Google...">{{ old('meta_description', $project->meta_description) }}</textarea>
                            <x-input-error :messages="$errors->get('meta_description')" class="mt-2" />
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end gap-3 pt-4 border-t border-default-200">
                    <a href="{{ route('projects.index') }}" class="btn border border-default-300 text-default-700 hover:bg-default-150 cursor-pointer">Cancel</a>
                    <button type="submit" id="save-project-btn" class="btn bg-primary text-white cursor-pointer flex items-center gap-1.5">
                        <i data-lucide="check" class="size-4"></i> Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Gallery Management Card -->
    @if($project->images->count() > 0)
    <div class="card mt-6">
        <div class="card-header">
            <h6 class="card-title text-base font-semibold text-default-800">Current Project Gallery</h6>
            <p class="text-sm text-default-500 mt-1">Manage existing media in the gallery. Deleting an item here will remove it immediately.</p>
        </div>
        <div class="card-body">
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-4">
                @foreach($project->images as $image)
                    <div class="relative group rounded-lg overflow-hidden border border-default-200 shadow-sm hover:shadow-md transition-all">
                        @if($image->type === 'video')
                            @if($image->storage_disk === 'r2')
                                <div class="w-full h-32 bg-black flex items-center justify-center">
                                    <video src="{{ $image->video_stream_url }}" class="w-full h-full object-cover" preload="metadata"></video>
                                </div>
                                <span class="absolute top-2 left-2 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-primary text-white rounded flex items-center gap-1 shadow pointer-events-none">
                                    <i class="size-3" data-lucide="film"></i> R2 VIDEO
                                </span>
                            @else
                                <img src="{{ $image->thumbnail_url }}" class="w-full h-32 object-cover bg-black" alt="Gallery Video" loading="lazy">
                                <span class="absolute top-2 left-2 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-danger text-white rounded flex items-center gap-1 shadow pointer-events-none">
                                    <i class="size-3" data-lucide="video"></i> VIDEO
                                </span>
                            @endif
                            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                                <div class="size-8 rounded-full bg-black/60 text-white flex items-center justify-center shadow">
                                    <i class="size-4 fill-current ml-0.5" data-lucide="play"></i>
                                </div>
                            </div>
                        @else
                            <img src="{{ asset('storage/' . $image->image_path) }}" class="w-full h-32 object-cover" alt="Gallery Image" loading="lazy">
                        @endif

                        <!-- Delete Button (Triggers Modal) -->
                        <button type="button"
                                class="dynamic-action-btn absolute top-2 right-2 opacity-0 group-hover:opacity-100 transition-opacity bg-danger/90 hover:bg-danger text-white p-1.5 rounded-full flex items-center justify-center shadow-lg transform hover:scale-110 transition-transform cursor-pointer"
                                data-hs-overlay="#dynamic-action-modal"
                                data-action-url="{{ route('projects.gallery.delete', [$project, $image->id]) }}"
                                data-action-type="delete-gallery">
                            <i class="size-4" data-lucide="x"></i>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif

    <!-- Dynamic Action Modal -->
    <div id="dynamic-action-modal" class="hs-overlay hidden size-full fixed top-0 start-0 z-[80] overflow-x-hidden overflow-y-auto pointer-events-none">
        <div class="hs-overlay-open:mt-7 hs-overlay-open:opacity-100 hs-overlay-open:duration-500 mt-0 opacity-0 ease-out transition-all sm:max-w-lg sm:w-full m-3 sm:mx-auto min-h-[calc(100%-3.5rem)] flex items-center">
            <div class="w-full flex flex-col bg-white border shadow-sm rounded-xl pointer-events-auto dark:bg-zinc-900 dark:border-zinc-800 dark:shadow-slate-700/70">
                <div class="p-6 overflow-y-auto text-center">
                    <div class="inline-flex justify-center items-center size-[62px] rounded-full border-4 border-warning/20 bg-warning/10 text-warning mb-4">
                        <i class="size-6" data-lucide="alert-triangle"></i>
                    </div>
                    <h3 id="modal-title" class="mb-2 text-xl font-bold text-default-800">Are you sure?</h3>
                    <p id="modal-description" class="text-default-500 font-sans">Do you really want to perform this action?</p>
                    <form id="modal-action-form" method="POST" action="">
                        @csrf
                        <input type="hidden" name="_method" id="modal-method" value="DELETE">
                        <div class="mt-8 flex justify-center gap-3">
                            <button type="button" class="btn bg-default-200 text-default-800 hover:bg-default-300 transition-colors" data-hs-overlay="#dynamic-action-modal">Cancel</button>
                            <button type="submit" id="modal-submit-btn" class="btn bg-danger text-white transition-colors">Yes, Confirm</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Upload Progress Modal -->
    <div id="upload-progress-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm hidden transition-opacity">
        <div class="bg-card w-full max-w-lg rounded-xl border border-default-200 shadow-2xl p-6 space-y-4 animate-in fade-in zoom-in-95 duration-200">
            <div class="flex items-center justify-between border-b border-default-200 pb-3">
                <div class="flex items-center gap-2.5">
                    <div class="p-2 rounded-lg bg-primary/10 text-primary">
                        <i data-lucide="upload-cloud" class="size-5"></i>
                    </div>
                    <div>
                        <h5 class="text-base font-semibold text-default-900" id="modal-title">Uploading Project Media</h5>
                        <p class="text-xs text-default-500" id="modal-subtitle">Staged media transfer process to ensure upload resilience</p>
                    </div>
                </div>
                <span id="modal-percentage-badge" class="px-2.5 py-1 text-xs font-bold rounded-full bg-primary/10 text-primary">0%</span>
            </div>

            <!-- Stage Stepper Pills -->
            <div class="grid grid-cols-2 gap-2 text-xs font-medium">
                <div id="stage-badge-images" class="p-2 rounded-lg border border-default-200 bg-default-50 flex items-center gap-2 text-default-600 transition-colors">
                    <span class="size-5 rounded-full bg-default-200 flex items-center justify-center text-[10px] font-bold shrink-0">1</span>
                    <span class="truncate">Gallery Photos</span>
                </div>
                <div id="stage-badge-video" class="p-2 rounded-lg border border-default-200 bg-default-50 flex items-center gap-2 text-default-600 transition-colors">
                    <span class="size-5 rounded-full bg-default-200 flex items-center justify-center text-[10px] font-bold shrink-0">2</span>
                    <span class="truncate">Media Storage Video</span>
                </div>
            </div>

            <!-- Overall Progress Bar -->
            <div class="space-y-1.5">
                <div class="flex justify-between text-xs text-default-600 font-medium">
                    <span id="modal-status-text">Preparing files...</span>
                    <span id="modal-count-text">0 / 0</span>
                </div>
                <div class="w-full h-2.5 bg-default-100 rounded-full overflow-hidden">
                    <div id="modal-progress-bar" class="h-full bg-primary transition-all duration-300 ease-out rounded-full" style="width: 0%"></div>
                </div>
            </div>

            <!-- Active Item Progress Info -->
            <div id="modal-active-file-box" class="p-3 bg-default-50 rounded-lg border border-default-200 text-xs flex items-center justify-between">
                <div class="flex items-center gap-2 truncate max-w-[70%]">
                    <i id="modal-active-file-icon" data-lucide="file-image" class="size-4 text-primary shrink-0"></i>
                    <span id="modal-active-file-name" class="truncate font-medium text-default-700">Preparing...</span>
                </div>
                <span id="modal-active-file-status" class="text-default-500 shrink-0 font-medium">0%</span>
            </div>

            <!-- Real-time transfer speed / byte metrics -->
            <div id="modal-transfer-metrics" class="text-[11px] text-default-500 flex items-center justify-between px-1">
                <span id="modal-bytes-text">0 MB / 0 MB</span>
                <span id="modal-speed-text"></span>
            </div>

            <!-- Error Action Panel -->
            <div id="modal-error-panel" class="hidden p-3 bg-rose-500/10 border border-rose-500/20 rounded-lg text-xs space-y-2">
                <div class="flex items-start gap-2 text-rose-600 dark:text-rose-400">
                    <i data-lucide="alert-triangle" class="size-4 shrink-0 mt-0.5"></i>
                    <span id="modal-error-message">Failed to upload file. Connection lost or format unsupported.</span>
                </div>
                <div class="flex justify-end gap-2 pt-1">
                    <button type="button" id="modal-cancel-btn" class="px-3 py-1.5 rounded bg-default-200 hover:bg-default-300 text-default-800 font-medium text-xs transition-colors cursor-pointer">
                        Cancel
                    </button>
                    <button type="button" id="modal-skip-btn" class="hidden px-3 py-1.5 rounded bg-default-200 hover:bg-default-300 text-default-800 font-medium text-xs transition-colors cursor-pointer">
                        Skip
                    </button>
                    <button type="button" id="modal-retry-btn" class="px-3 py-1.5 rounded bg-rose-600 hover:bg-rose-700 text-white font-medium text-xs transition-colors cursor-pointer flex items-center gap-1">
                        <i data-lucide="refresh-cw" class="size-3"></i> Retry
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Drag and Drop Gallery Logic
            const dropzone = document.getElementById('gallery-dropzone');
            const fileInput = document.getElementById('gallery_images');
            const previewArea = document.getElementById('gallery-preview');

            if (dropzone && fileInput && previewArea) {
                const errorBox = document.getElementById('gallery-upload-errors');
                const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
                const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
                const maxFileSize = 4 * 1024 * 1024;
                const existingGalleryCount = {{ $project->images->count() }};
                const maxFiles = Math.max(0, 10 - existingGalleryCount);

                const showGalleryErrors = (messages) => {
                    if (!errorBox) return;

                    errorBox.innerHTML = '';
                    messages.forEach((message) => {
                        const p = document.createElement('p');
                        p.className = 'text-sm flex items-center gap-1';
                        p.textContent = message;
                        errorBox.appendChild(p);
                    });
                    errorBox.classList.remove('hidden');
                };

                const clearGalleryErrors = () => {
                    if (!errorBox) return;

                    errorBox.innerHTML = '';
                    errorBox.classList.add('hidden');
                };

                const validateFiles = (files) => {
                    const errors = [];
                    const selectedFiles = Array.from(files);

                    if (selectedFiles.length > maxFiles) {
                        errors.push(maxFiles > 0
                            ? `You can upload up to ${maxFiles} more gallery photos.`
                            : 'Gallery already has 10 photos. Delete an existing photo before uploading more.');
                    }

                    selectedFiles.forEach((file) => {
                        const extension = file.name.split('.').pop().toLowerCase();

                        if (!allowedTypes.includes(file.type) || !allowedExtensions.includes(extension)) {
                            errors.push(`${file.name}: format must be JPG, PNG, or WEBP.`);
                        }

                        if (file.size > maxFileSize) {
                            errors.push(`${file.name}: size may not be greater than 4 MB.`);
                        }
                    });

                    return errors;
                };

                const appendPreview = (file, src) => {
                    const div = document.createElement('div');
                    div.className = 'relative rounded overflow-hidden aspect-square border border-default-200';

                    const img = document.createElement('img');
                    img.src = src;
                    img.className = 'w-full h-full object-cover';
                    img.alt = file.name;

                    const overlay = document.createElement('div');
                    overlay.className = 'absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 hover:opacity-100 transition-opacity';

                    const label = document.createElement('span');
                    label.className = 'text-white text-xs font-semibold px-2 text-center line-clamp-2';
                    label.textContent = file.name;

                    overlay.appendChild(label);
                    div.appendChild(img);
                    div.appendChild(overlay);
                    previewArea.appendChild(div);
                };

                const handleFiles = (files) => {
                    const selectedFiles = Array.from(files);
                    const errors = validateFiles(selectedFiles);

                    if (errors.length > 0) {
                        showGalleryErrors(errors);
                        previewArea.innerHTML = '';
                        previewArea.classList.add('hidden');
                        fileInput.value = '';
                        return false;
                    }

                    clearGalleryErrors();
                    previewArea.innerHTML = '';

                    if (selectedFiles.length === 0) {
                        previewArea.classList.add('hidden');
                        return true;
                    }

                    previewArea.classList.remove('hidden');

                    selectedFiles.forEach((file) => {
                        const reader = new FileReader();
                        reader.onload = (e) => appendPreview(file, e.target.result);
                        reader.readAsDataURL(file);
                    });

                    return true;
                };

                // Handle file input change
                fileInput.addEventListener('change', (e) => {
                    handleFiles(e.target.files);
                });

                // Drag and Drop events
                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                    dropzone.addEventListener(eventName, preventDefaults, false);
                });

                function preventDefaults(e) {
                    e.preventDefault();
                    e.stopPropagation();
                }

                ['dragenter', 'dragover'].forEach(eventName => {
                    dropzone.addEventListener(eventName, highlight, false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    dropzone.addEventListener(eventName, unhighlight, false);
                });

                function highlight(e) {
                    dropzone.classList.add('bg-primary/10', 'border-primary');
                }

                function unhighlight(e) {
                    dropzone.classList.remove('bg-primary/10', 'border-primary');
                }

                dropzone.addEventListener('drop', handleDrop, false);

                function handleDrop(e) {
                    const files = e.dataTransfer.files;

                    if (!handleFiles(files)) {
                        return;
                    }

                    // Assign files to the native input
                    const dataTransfer = new DataTransfer();
                    Array.from(files).forEach(file => dataTransfer.items.add(file));
                    fileInput.files = dataTransfer.files;
                }
            }

            // YouTube URL Normalizer & Live Preview Helper
            function extractYouTubeVideoId(url) {
                if (!url) return null;
                url = url.trim();
                if (!/^https?:\/\//i.test(url)) {
                    url = 'https://' + url;
                }
                try {
                    const parsed = new URL(url);
                    const host = parsed.hostname.toLowerCase();
                    if (host === 'youtu.be' || host.endsWith('.youtu.be')) {
                        const id = parsed.pathname.slice(1).split('/')[0];
                        return /^[a-zA-Z0-9_-]{11}$/.test(id) ? id : null;
                    }
                    if (host.includes('youtube.com')) {
                        const path = parsed.pathname;
                        const match = path.match(/^\/(?:shorts|embed|v|live)\/([a-zA-Z0-9_-]{11})/i);
                        if (match) return match[1];
                        const v = parsed.searchParams.get('v');
                        if (v && /^[a-zA-Z0-9_-]{11}$/.test(v)) return v;
                    }
                } catch(e) {}
                return null;
            }

            function updateYouTubePreview(input) {
                const group = input.closest('.video-input-group');
                if (!group) return;
                const previewCard = group.querySelector('.youtube-preview-card');
                if (!previewCard) return;

                let val = input.value.trim();
                if (!val) {
                    previewCard.classList.add('hidden');
                    previewCard.innerHTML = '';
                    return;
                }

                const videoId = extractYouTubeVideoId(val);
                if (videoId) {
                    previewCard.innerHTML = `
                        <img src="https://img.youtube.com/vi/${videoId}/hqdefault.jpg" class="w-20 h-12 object-cover rounded border border-default-200 shrink-0" alt="Video Thumbnail" onerror="this.src='https://img.youtube.com/vi/${videoId}/default.jpg'">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-1.5 font-medium text-success text-xs">
                                <i data-lucide="check-circle" class="size-3.5"></i>
                                <span>Verified YouTube URL</span>
                            </div>
                            <a href="https://www.youtube.com/watch?v=${videoId}" target="_blank" rel="noopener noreferrer" class="text-[11px] text-primary hover:underline flex items-center gap-1 mt-0.5 truncate">
                                Open Video on YouTube <i data-lucide="external-link" class="size-3"></i>
                            </a>
                        </div>
                    `;
                    previewCard.classList.remove('hidden');
                } else {
                    previewCard.innerHTML = `
                        <div class="flex items-center gap-1.5 text-danger font-medium text-xs">
                            <i data-lucide="alert-circle" class="size-4 shrink-0"></i>
                            <span>Invalid YouTube URL format. Use youtube.com/watch?v=... or youtu.be/...</span>
                        </div>
                    `;
                    previewCard.classList.remove('hidden');
                }

                if (window.lucide && typeof window.lucide.createIcons === 'function') {
                    window.lucide.createIcons({ root: previewCard });
                }
            }

            // Render Persisted Temporary Images from previous validation failure
            const persistedContainer = document.getElementById('persisted-temp-images-container');
            const persistedInputs = persistedContainer ? Array.from(persistedContainer.querySelectorAll('input[name="temp_gallery_images[]"]')) : [];
            if (persistedInputs.length > 0 && previewArea) {
                previewArea.classList.remove('hidden');
                persistedInputs.forEach((input) => {
                    const tempPath = input.value;
                    const div = document.createElement('div');
                    div.className = 'relative rounded overflow-hidden aspect-square border-2 border-primary/40 shadow-sm bg-default-100 group';
                    div.innerHTML = `
                        <img src="/storage/${tempPath}" class="w-full h-full object-cover" alt="Uploaded Photo" onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=\\'http://www.w3.org/2000/svg\\' width=\\'40\\' height=\\'40\\' viewBox=\\'0 0 24 24\\' fill=\\'none\\' stroke=\\'%23888\\' stroke-width=\\'2\\'><rect width=\\'18\\' height=\\'18\\' x=\\'3\\' y=\\'3\\' rx=\\'2\\'/><circle cx=\\'9\\' cy=\\'9\\' r=\\'2\\'/><path d=\\'m21 15-3.086-3.086a2 2 0 0 0-2.828 0L6 21\\'/></svg>'">
                        <span class="absolute top-1.5 left-1.5 px-1.5 py-0.5 rounded text-[10px] font-semibold bg-primary text-white shadow">Uploaded</span>
                        <button type="button" class="remove-persisted-temp-btn absolute top-1.5 right-1.5 size-6 rounded-full bg-danger text-white flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity cursor-pointer shadow hover:bg-danger/80" title="Remove photo">
                            <i data-lucide="x" class="size-3.5"></i>
                        </button>
                    `;
                    div.querySelector('.remove-persisted-temp-btn').addEventListener('click', () => {
                        input.remove();
                        div.remove();
                        if (previewArea.children.length === 0) {
                            previewArea.classList.add('hidden');
                        }
                    });
                    previewArea.appendChild(div);
                });
                if (window.lucide && typeof window.lucide.createIcons === 'function') {
                    window.lucide.createIcons({ root: previewArea });
                }
            }

            // Fallback YouTube Input Handler
            const fallbackYoutubeInput = document.getElementById('fallback-youtube-input');
            if (fallbackYoutubeInput) {
                fallbackYoutubeInput.addEventListener('input', () => updateYouTubePreview(fallbackYoutubeInput));
                fallbackYoutubeInput.addEventListener('blur', () => {
                    let val = fallbackYoutubeInput.value.trim();
                    if (val && !/^https?:\/\//i.test(val) && (val.includes('youtube.com') || val.includes('youtu.be'))) {
                        fallbackYoutubeInput.value = 'https://' + val;
                    }
                    updateYouTubePreview(fallbackYoutubeInput);
                });
                if (fallbackYoutubeInput.value.trim()) {
                    updateYouTubePreview(fallbackYoutubeInput);
                }
            }

            // Video Showcase Dropzone & Preview Handler
            const videoDropzone = document.getElementById('video-dropzone');
            const videoFileInput = document.getElementById('video-file-input');
            const videoPreviewCard = document.getElementById('video-preview-card');
            const videoPreviewPlayer = document.getElementById('video-preview-player');
            const videoPreviewName = document.getElementById('video-preview-name');
            const videoPreviewMeta = document.getElementById('video-preview-meta');
            const videoChangeBtn = document.getElementById('video-change-btn');
            const videoRemoveBtn = document.getElementById('video-remove-btn');
            const submittedVideoKey = document.getElementById('submitted-video-key');
            const submittedVideoSize = document.getElementById('submitted-video-size');
            const submittedVideoMime = document.getElementById('submitted-video-mime');
            const existingR2VideoCard = document.getElementById('existing-r2-video-card');
            const replaceExistingVideoBtn = document.getElementById('replace-existing-video-btn');

            let selectedVideoFile = null;

            if (replaceExistingVideoBtn && videoFileInput) {
                replaceExistingVideoBtn.addEventListener('click', () => videoFileInput.click());
            }

            if (videoDropzone && videoFileInput) {
                videoDropzone.addEventListener('click', () => videoFileInput.click());

                ['dragenter', 'dragover'].forEach(eventName => {
                    videoDropzone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        videoDropzone.classList.add('bg-primary/10', 'border-primary');
                    }, false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    videoDropzone.addEventListener(eventName, (e) => {
                        e.preventDefault();
                        e.stopPropagation();
                        videoDropzone.classList.remove('bg-primary/10', 'border-primary');
                    }, false);
                });

                videoDropzone.addEventListener('drop', (e) => {
                    const files = e.dataTransfer.files;
                    if (files && files.length > 0) {
                        handleVideoSelect(files[0]);
                    }
                });

                videoFileInput.addEventListener('change', (e) => {
                    if (e.target.files && e.target.files.length > 0) {
                        handleVideoSelect(e.target.files[0]);
                    }
                });

                if (videoChangeBtn) {
                    videoChangeBtn.addEventListener('click', () => videoFileInput.click());
                }

                if (videoRemoveBtn) {
                    videoRemoveBtn.addEventListener('click', () => {
                        selectedVideoFile = null;
                        videoFileInput.value = '';
                        if (submittedVideoKey) submittedVideoKey.value = '';
                        if (submittedVideoSize) submittedVideoSize.value = '';
                        if (submittedVideoMime) submittedVideoMime.value = '';
                        if (videoPreviewPlayer) {
                            videoPreviewPlayer.pause();
                            videoPreviewPlayer.removeAttribute('src');
                            videoPreviewPlayer.load();
                        }
                        if (videoPreviewCard) videoPreviewCard.classList.add('hidden');
                        if (existingR2VideoCard) {
                            existingR2VideoCard.classList.remove('hidden');
                        } else if (videoDropzone) {
                            videoDropzone.classList.remove('hidden');
                        }
                    });
                }

                function handleVideoSelect(file) {
                    const allowedTypes = ['video/mp4', 'video/webm'];
                    const allowedExtensions = ['mp4', 'webm'];
                    const extension = file.name.split('.').pop().toLowerCase();

                    if (!allowedTypes.includes(file.type) && !allowedExtensions.includes(extension)) {
                        alert('Unsupported video format. Please select an MP4 or WebM video.');
                        videoFileInput.value = '';
                        return;
                    }

                    const maxBytes = 52428800; // 50 MB
                    if (file.size > maxBytes) {
                        alert('Video size exceeds 50 MB. Please compress your video before uploading.');
                        videoFileInput.value = '';
                        return;
                    }

                    selectedVideoFile = file;
                    if (submittedVideoKey) submittedVideoKey.value = '';
                    if (submittedVideoSize) submittedVideoSize.value = file.size;
                    if (submittedVideoMime) submittedVideoMime.value = file.type || 'video/mp4';

                    const sizeInMb = (file.size / (1024 * 1024)).toFixed(1);
                    if (videoPreviewName) videoPreviewName.textContent = file.name;
                    if (videoPreviewMeta) videoPreviewMeta.textContent = `${sizeInMb} MB • Ready to save`;

                    const objectUrl = URL.createObjectURL(file);
                    if (videoPreviewPlayer) {
                        videoPreviewPlayer.src = objectUrl;
                    }

                    if (existingR2VideoCard) existingR2VideoCard.classList.add('hidden');
                    if (videoDropzone) videoDropzone.classList.add('hidden');
                    if (videoPreviewCard) videoPreviewCard.classList.remove('hidden');
                    if (window.lucide && typeof window.lucide.createIcons === 'function') {
                        window.lucide.createIcons({ root: videoPreviewCard });
                    }
                }
            }

            // Optional YouTube accordion toggle
            const toggleYoutubeBtn = document.getElementById('toggle-youtube-link-btn');
            const youtubeSection = document.getElementById('youtube-link-section');
            if (toggleYoutubeBtn && youtubeSection) {
                toggleYoutubeBtn.addEventListener('click', () => {
                    youtubeSection.classList.toggle('hidden');
                });
            }

            // Staged Asynchronous Gallery & Video Upload Orchestration
            const projectForm = document.getElementById('project-form');
            const uploadModal = document.getElementById('upload-progress-modal');
            const modalProgressBar = document.getElementById('modal-progress-bar');
            const modalPercentageBadge = document.getElementById('modal-percentage-badge');
            const modalStatusText = document.getElementById('modal-status-text');
            const modalCountText = document.getElementById('modal-count-text');
            const modalActiveFileIcon = document.getElementById('modal-active-file-icon');
            const modalActiveFileName = document.getElementById('modal-active-file-name');
            const modalActiveFileStatus = document.getElementById('modal-active-file-status');
            const modalBytesText = document.getElementById('modal-bytes-text');
            const modalSpeedText = document.getElementById('modal-speed-text');
            const modalErrorPanel = document.getElementById('modal-error-panel');
            const modalErrorMessage = document.getElementById('modal-error-message');
            const modalCancelBtn = document.getElementById('modal-cancel-btn');
            const modalRetryBtn = document.getElementById('modal-retry-btn');
            const modalSkipBtn = document.getElementById('modal-skip-btn');
            const stageBadgeImages = document.getElementById('stage-badge-images');
            const stageBadgeVideo = document.getElementById('stage-badge-video');

            let isStagedUploading = false;
            let currentActiveXhr = null;

            if (modalCancelBtn) {
                modalCancelBtn.addEventListener('click', () => {
                    if (currentActiveXhr) {
                        currentActiveXhr.abort();
                        currentActiveXhr = null;
                    }
                    isStagedUploading = false;
                    if (uploadModal) uploadModal.classList.add('hidden');
                    const saveBtn = document.getElementById('save-project-btn');
                    if (saveBtn) {
                        saveBtn.disabled = false;
                        saveBtn.classList.remove('opacity-70', 'cursor-not-allowed');
                    }
                });
            }

            if (projectForm) {
                projectForm.addEventListener('submit', function(e) {
                    if (isStagedUploading) {
                        e.preventDefault();
                        return;
                    }

                    if (!projectForm.checkValidity()) {
                        projectForm.reportValidity();
                        return;
                    }

                    // Holistic Quota Check before initiating uploads
                    const existingMediaCount = {{ $project->images->count() }};
                    const persistedTempCount = document.querySelectorAll('input[name="temp_gallery_images[]"]').length;
                    const galleryFiles = fileInput && fileInput.files ? Array.from(fileInput.files) : [];
                    const fallbackYoutubeVal = document.getElementById('fallback-youtube-input')?.value.trim() || '';
                    const hasSelectedVideo = selectedVideoFile !== null || (submittedVideoKey && submittedVideoKey.value.trim() !== '');

                    const existingVideoCount = {{ $project->images->where('type', 'video')->count() }};
                    let netNewVideos = 0;
                    if (hasSelectedVideo || fallbackYoutubeVal !== '') {
                        netNewVideos = existingVideoCount > 0 ? 0 : 1;
                    }

                    const totalItems = existingMediaCount + persistedTempCount + galleryFiles.length + netNewVideos;
                    if (totalItems > 10) {
                        e.preventDefault();
                        alert(`Total gallery quota is maximum 10 items (photos and videos combined). Currently submitted: ${totalItems} items (${existingMediaCount} saved media, ${persistedTempCount + galleryFiles.length} new photos, ${netNewVideos} new videos). Please reduce your selection.`);
                        return;
                    }

                    const hasImagesToUpload = galleryFiles.length > 0;
                    const hasVideoToUpload = selectedVideoFile !== null && (!submittedVideoKey || !submittedVideoKey.value);

                    // If nothing needs staged upload, proceed with native submit
                    if (!hasImagesToUpload && !hasVideoToUpload) {
                        const saveBtn = document.getElementById('save-project-btn');
                        if (saveBtn) {
                            saveBtn.disabled = true;
                            saveBtn.classList.add('opacity-70', 'cursor-not-allowed');
                        }
                        return;
                    }

                    e.preventDefault();
                    isStagedUploading = true;
                    const saveBtn = document.getElementById('save-project-btn');
                    if (saveBtn) {
                        saveBtn.disabled = true;
                        saveBtn.classList.add('opacity-70', 'cursor-not-allowed');
                    }

                    if (uploadModal) {
                        uploadModal.classList.remove('hidden');
                        if (window.lucide && typeof window.lucide.createIcons === 'function') {
                            window.lucide.createIcons({ root: uploadModal });
                        }
                    }

                    const tempPaths = [];

                    // Setup stage indicator pills
                    if (stageBadgeImages) {
                        if (!hasImagesToUpload) {
                            stageBadgeImages.classList.add('opacity-40');
                        } else {
                            stageBadgeImages.classList.remove('opacity-40');
                        }
                    }
                    if (stageBadgeVideo) {
                        if (!hasVideoToUpload) {
                            stageBadgeVideo.classList.add('opacity-40');
                        } else {
                            stageBadgeVideo.classList.remove('opacity-40');
                        }
                    }

                    // Start Phase 1: Upload gallery images
                    if (hasImagesToUpload) {
                        startImageUploads();
                    } else if (hasVideoToUpload) {
                        startVideoUpload();
                    }

                    function startImageUploads() {
                        let currentIndex = 0;
                        const totalFiles = galleryFiles.length;

                        if (stageBadgeImages) {
                            stageBadgeImages.classList.add('border-primary', 'bg-primary/10', 'text-primary');
                        }

                        function uploadNextFile() {
                            if (currentIndex >= totalFiles) {
                                if (stageBadgeImages) {
                                    stageBadgeImages.classList.remove('border-primary', 'bg-primary/10', 'text-primary');
                                    stageBadgeImages.classList.add('border-success/30', 'bg-success/10', 'text-success');
                                }
                                if (hasVideoToUpload) {
                                    startVideoUpload();
                                } else {
                                    finalizeSubmission();
                                }
                                return;
                            }

                            const file = galleryFiles[currentIndex];
                            if (modalCountText) modalCountText.textContent = `${currentIndex + 1} / ${totalFiles}`;
                            if (modalActiveFileName) modalActiveFileName.textContent = file.name;
                            if (modalActiveFileStatus) modalActiveFileStatus.textContent = '0%';
                            if (modalStatusText) modalStatusText.textContent = `Uploading photo (${currentIndex + 1} of ${totalFiles})`;
                            if (modalErrorPanel) modalErrorPanel.classList.add('hidden');
                            if (modalBytesText) modalBytesText.textContent = `${(file.size / (1024 * 1024)).toFixed(1)} MB`;
                            if (modalSpeedText) modalSpeedText.textContent = '';

                            const overallPercent = Math.round((currentIndex / (totalFiles + (hasVideoToUpload ? 1 : 0))) * 100);
                            if (modalProgressBar) modalProgressBar.style.width = `${overallPercent}%`;
                            if (modalPercentageBadge) modalPercentageBadge.textContent = `${overallPercent}%`;

                            const formData = new FormData();
                            formData.append('file', file);
                            const tokenEl = document.querySelector('input[name="_token"]');
                            if (tokenEl) formData.append('_token', tokenEl.value);

                            const xhr = new XMLHttpRequest();
                            currentActiveXhr = xhr;
                            xhr.open('POST', '{{ route("projects.upload-temp-gallery") }}', true);
                            xhr.setRequestHeader('Accept', 'application/json');
                            xhr.timeout = 60000;

                            xhr.upload.onprogress = function(event) {
                                if (event.lengthComputable) {
                                    const filePercent = Math.round((event.loaded / event.total) * 100);
                                    if (modalActiveFileStatus) modalActiveFileStatus.textContent = `${filePercent}%`;
                                }
                            };

                            xhr.onload = function() {
                                if (xhr.status === 200) {
                                    try {
                                        const res = JSON.parse(xhr.responseText);
                                        if (res.status === 'success' && res.temp_path) {
                                            tempPaths.push(res.temp_path);
                                            currentIndex++;
                                            uploadNextFile();
                                            return;
                                        }
                                    } catch(err) {}
                                }
                                handleFileError(xhr);
                            };

                            xhr.onerror = function() { handleFileError(xhr); };
                            xhr.ontimeout = function() {
                                handleFileError({ status: 408, responseText: JSON.stringify({ message: `Upload timed out for photo ${file.name}.` }) });
                            };

                            function handleFileError(xhrErr) {
                                let msg = `Failed to upload photo ${file.name}.`;
                                try {
                                    const res = JSON.parse(xhrErr.responseText);
                                    if (res.message) msg = res.message;
                                } catch(e) {}

                                if (modalErrorMessage) modalErrorMessage.textContent = msg;
                                if (modalErrorPanel) modalErrorPanel.classList.remove('hidden');
                                if (modalSkipBtn) {
                                    modalSkipBtn.classList.remove('hidden');
                                    modalSkipBtn.onclick = function() {
                                        modalErrorPanel.classList.add('hidden');
                                        currentIndex++;
                                        uploadNextFile();
                                    };
                                }
                                if (modalRetryBtn) {
                                    modalRetryBtn.onclick = function() {
                                        modalErrorPanel.classList.add('hidden');
                                        uploadNextFile();
                                    };
                                }
                            }

                            xhr.send(formData);
                        }

                        uploadNextFile();
                    }

                    function startVideoUpload() {
                        if (!selectedVideoFile) {
                            finalizeSubmission();
                            return;
                        }

                        if (stageBadgeVideo) {
                            stageBadgeVideo.classList.add('border-primary', 'bg-primary/10', 'text-primary');
                        }

                        if (modalActiveFileIcon) {
                            modalActiveFileIcon.setAttribute('data-lucide', 'film');
                        }
                        if (modalActiveFileName) modalActiveFileName.textContent = selectedVideoFile.name;
                        if (modalStatusText) modalStatusText.textContent = 'Generating Cloudflare R2 upload ticket...';
                        if (modalCountText) modalCountText.textContent = 'Video Stage';
                        if (modalErrorPanel) modalErrorPanel.classList.add('hidden');
                        if (modalSkipBtn) modalSkipBtn.classList.add('hidden');

                        const csrfToken = document.querySelector('input[name="_token"]')?.value || '';

                        // Step A: Request Presigned URL from Laravel backend
                        fetch('{{ route("projects.video.presign-upload") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrfToken,
                            },
                            body: JSON.stringify({
                                filename: selectedVideoFile.name,
                                file_size: selectedVideoFile.size,
                                mime_type: selectedVideoFile.type || 'video/mp4',
                            }),
                        })
                        .then(res => res.json())
                        .then(data => {
                            if (data.status !== 'success' || !data.upload_url || !data.key) {
                                throw new Error(data.message || 'Failed to acquire Cloudflare R2 upload authorization.');
                            }

                            // Step B: Direct PUT Stream to Cloudflare R2
                            if (modalStatusText) modalStatusText.textContent = 'Uploading video to Cloudflare R2...';
                            const xhr = new XMLHttpRequest();
                            currentActiveXhr = xhr;
                            xhr.open('PUT', data.upload_url, true);
                            xhr.setRequestHeader('Content-Type', selectedVideoFile.type || 'video/mp4');
                            xhr.timeout = 300000; // 5 minutes timeout for 50MB

                            let startTime = Date.now();

                            xhr.upload.onprogress = function(event) {
                                if (event.lengthComputable) {
                                    const percent = Math.round((event.loaded / event.total) * 100);
                                    if (modalActiveFileStatus) modalActiveFileStatus.textContent = `${percent}%`;
                                    if (modalProgressBar) modalProgressBar.style.width = `${percent}%`;
                                    if (modalPercentageBadge) modalPercentageBadge.textContent = `${percent}%`;

                                    const loadedMb = (event.loaded / (1024 * 1024)).toFixed(1);
                                    const totalMb = (event.total / (1024 * 1024)).toFixed(1);
                                    if (modalBytesText) modalBytesText.textContent = `${loadedMb} MB / ${totalMb} MB`;

                                    const elapsedSeconds = (Date.now() - startTime) / 1000;
                                    if (elapsedSeconds > 0.5) {
                                        const speedBytesPerSec = event.loaded / elapsedSeconds;
                                        const speedMbPerSec = (speedBytesPerSec / (1024 * 1024)).toFixed(1);
                                        const remainingBytes = event.total - event.loaded;
                                        const etaSeconds = Math.round(remainingBytes / speedBytesPerSec);
                                        if (modalSpeedText) {
                                            modalSpeedText.textContent = `${speedMbPerSec} MB/s • ~${etaSeconds}s remaining`;
                                        }
                                    }
                                }
                            };

                            xhr.onload = function() {
                                if (xhr.status === 200 || xhr.status === 204) {
                                    if (submittedVideoKey) submittedVideoKey.value = data.key;
                                    if (submittedVideoSize) submittedVideoSize.value = selectedVideoFile.size;
                                    if (submittedVideoMime) submittedVideoMime.value = selectedVideoFile.type || 'video/mp4';

                                    if (stageBadgeVideo) {
                                        stageBadgeVideo.classList.remove('border-primary', 'bg-primary/10', 'text-primary');
                                        stageBadgeVideo.classList.add('border-success/30', 'bg-success/10', 'text-success');
                                    }

                                    finalizeSubmission();
                                } else {
                                    handleVideoError(`Cloudflare R2 upload failed with HTTP status ${xhr.status}.`);
                                }
                            };

                            xhr.onerror = function() {
                                handleVideoError('Connection to Cloudflare R2 was interrupted during video transfer.');
                            };

                            xhr.ontimeout = function() {
                                handleVideoError('Cloudflare R2 video transfer timed out. Please check your internet connection.');
                            };

                            xhr.send(selectedVideoFile);
                        })
                        .catch(err => {
                            handleVideoError(err.message || 'An error occurred while authorizing video upload.');
                        });

                        function handleVideoError(msg) {
                            if (modalErrorMessage) modalErrorMessage.textContent = msg;
                            if (modalErrorPanel) modalErrorPanel.classList.remove('hidden');
                            if (modalActiveFileStatus) modalActiveFileStatus.textContent = 'Failed';
                            if (modalRetryBtn) {
                                modalRetryBtn.onclick = function() {
                                    modalErrorPanel.classList.add('hidden');
                                    startVideoUpload();
                                };
                            }
                        }
                    }

                    function finalizeSubmission() {
                        if (modalStatusText) modalStatusText.textContent = 'Saving project data...';
                        if (modalProgressBar) modalProgressBar.style.width = '100%';
                        if (modalPercentageBadge) modalPercentageBadge.textContent = '100%';

                        tempPaths.forEach(p => {
                            const hidden = document.createElement('input');
                            hidden.type = 'hidden';
                            hidden.name = 'temp_gallery_images[]';
                            hidden.value = p;
                            projectForm.appendChild(hidden);
                        });

                        if (fileInput) fileInput.value = '';
                        if (videoFileInput) videoFileInput.value = '';
                        projectForm.submit();
                    }
                });
            }

            // Auto-scroll to first invalid element if validation failed
            @if ($errors->any())
                const firstInvalidField = document.querySelector('.has-error input, .has-error textarea, .has-error select, input:invalid, .border-danger, [aria-invalid="true"]');
                if (firstInvalidField) {
                    setTimeout(() => {
                        firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstInvalidField.focus();
                    }, 150);
                } else {
                    const errorBanner = document.getElementById('global-error-banner');
                    if (errorBanner) {
                        errorBanner.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            @endif

            // Slug Auto-generation
            const titleInput = document.getElementById('title');
            const slugInput = document.getElementById('slug');

            if (titleInput && slugInput) {
                titleInput.addEventListener('input', function() {
                    let title = this.value;
                    let slug = title.toLowerCase()
                        .trim()
                        .replace(/[^a-z0-9 -]/g, '') // remove invalid chars
                        .replace(/\s+/g, '-') // collapse whitespace and replace by -
                        .replace(/-+/g, '-'); // collapse dashes
                    slugInput.value = slug;
                });
            }

            // Dynamic Modal Logic
            const actionButtons = document.querySelectorAll('.dynamic-action-btn');
            const modalForm = document.getElementById('modal-action-form');
            const modalTitle = document.getElementById('modal-title');
            const modalDescription = document.getElementById('modal-description');
            const modalMethod = document.getElementById('modal-method');
            const modalSubmitBtn = document.getElementById('modal-submit-btn');

            if (actionButtons.length > 0) {
                actionButtons.forEach(button => {
                    button.addEventListener('click', function () {
                        const actionUrl = this.getAttribute('data-action-url');
                        const actionType = this.getAttribute('data-action-type');

                        modalForm.action = actionUrl;

                        if (actionType === 'delete-gallery') {
                            modalMethod.value = 'DELETE';
                            modalTitle.textContent = 'Delete Gallery Item?';
                            modalDescription.textContent = 'Are you sure you want to delete this item from the gallery? This action cannot be undone.';
                            modalSubmitBtn.className = 'btn bg-danger text-white hover:bg-red-700';
                            modalSubmitBtn.innerHTML = 'Yes, Delete';
                        }
                    });
                });
            }

            // Property Promotion & Conditional ROI Logic
            const isPromotionCheckbox = document.getElementById('is_for_sale_or_rent');
            const promotionContainer = document.getElementById('promotion-fields-container');
            const propertyTypeSelect = document.getElementById('property_type');
            const roiWrapper = document.getElementById('roi-estimation-wrapper');
            const roiInput = document.getElementById('roi_estimation');
            const kosInfoCallout = document.getElementById('kos-info-callout');

            function handlePropertyTypeChange() {
                if (!isPromotionCheckbox || !isPromotionCheckbox.checked) {
                    if (roiWrapper) roiWrapper.classList.add('hidden');
                    if (kosInfoCallout) kosInfoCallout.classList.add('hidden');
                    if (roiInput) roiInput.removeAttribute('required');
                    return;
                }

                const selectedType = propertyTypeSelect ? propertyTypeSelect.value : '';

                if (selectedType === 'Sale' || selectedType === 'Investment') {
                    if (roiWrapper) roiWrapper.classList.remove('hidden');
                    if (kosInfoCallout) kosInfoCallout.classList.add('hidden');
                    if (roiInput) roiInput.setAttribute('required', 'required');
                } else if (selectedType === 'Rent') {
                    if (roiWrapper) roiWrapper.classList.add('hidden');
                    if (kosInfoCallout) kosInfoCallout.classList.remove('hidden');
                    if (roiInput) {
                        roiInput.removeAttribute('required');
                    }
                } else {
                    if (roiWrapper) roiWrapper.classList.add('hidden');
                    if (kosInfoCallout) kosInfoCallout.classList.add('hidden');
                    if (roiInput) roiInput.removeAttribute('required');
                }
            }

            function handlePromotionToggle() {
                if (!isPromotionCheckbox || !promotionContainer) return;

                if (isPromotionCheckbox.checked) {
                    promotionContainer.classList.remove('hidden');
                    if (propertyTypeSelect) propertyTypeSelect.setAttribute('required', 'required');
                    handlePropertyTypeChange();
                } else {
                    promotionContainer.classList.add('hidden');
                    if (propertyTypeSelect) propertyTypeSelect.removeAttribute('required');
                    if (roiInput) roiInput.removeAttribute('required');
                    if (roiWrapper) roiWrapper.classList.add('hidden');
                    if (kosInfoCallout) kosInfoCallout.classList.add('hidden');
                }
            }

            if (isPromotionCheckbox) {
                isPromotionCheckbox.addEventListener('change', handlePromotionToggle);
            }

            if (propertyTypeSelect) {
                propertyTypeSelect.addEventListener('change', handlePropertyTypeChange);
            }

            // Initialize state on page load
            handlePromotionToggle();
        });
    </script>

    @include('projects.partials.location-nearby-js')
@endsection
