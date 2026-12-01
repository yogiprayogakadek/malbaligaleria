@php($editing = isset($facility))

@if ($editing)
    <div class="mb-4 row align-items-start">
        <label class="form-label col-lg-3 col-form-label">Current Image</label>
        <div class="col-lg-9">
            <img src="{{ asset('storage/' . $facility->image_path) }}" alt="{{ $facility->name }}" width="320" height="210"
                class="rounded shadow-sm border object-fit-cover">
        </div>
    </div>
@endif

<div class="mb-4 row align-items-start">
    <label for="image" class="form-label col-lg-3 col-form-label">
        {{ $editing ? 'Replace Image (Optional)' : 'Upload Image' }}
    </label>
    <div class="col-lg-9">
        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image"
            accept="image/jpeg,image/png,image/webp" {{ $editing ? '' : 'required' }}>
        <small class="text-muted d-block mt-1">JPEG, PNG, or WebP. Maximum file size 2 MB.</small>
        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-4 row align-items-center">
    <div class="offset-lg-3 col-lg-9">
        <input type="hidden" name="compress_image_submitted" value="1">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="compress_image" id="compress_image" value="1" checked>
            <label class="form-check-label" for="compress_image">Compress image on upload</label>
        </div>
    </div>
</div>

<div class="mb-4 row align-items-start">
    <label for="name" class="form-label col-lg-3 col-form-label">Facility Name</label>
    <div class="col-lg-9">
        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
            maxlength="255" value="{{ old('name', $facility->name ?? '') }}" placeholder="Example: Wheelchair" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-4 row align-items-start">
    <label for="caption" class="form-label col-lg-3 col-form-label">Caption (Optional)</label>
    <div class="col-lg-9">
        <input type="text" class="form-control @error('caption') is-invalid @enderror" id="caption" name="caption"
            maxlength="160" value="{{ old('caption', $facility->caption ?? '') }}"
            placeholder="A short line shown below the facility name">
        <small class="text-muted d-block mt-1">Maximum 160 characters.</small>
        @error('caption')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-4 row align-items-start">
    <label for="location" class="form-label col-lg-3 col-form-label">Location (Optional)</label>
    <div class="col-lg-9">
        <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location"
            maxlength="255" value="{{ old('location', $facility->location ?? '') }}"
            placeholder="Example: Customer Service, Ground Floor">
        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-4 row align-items-start">
    <label for="description" class="form-label col-lg-3 col-form-label">Description (Optional)</label>
    <div class="col-lg-9">
        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
            rows="5" maxlength="2000" placeholder="Explain what is available and how visitors can use it">{{ old('description', $facility->description ?? '') }}</textarea>
        <small class="text-muted d-block mt-1">Maximum 2,000 characters.</small>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-4 row align-items-start">
    <label for="sort_order" class="form-label col-lg-3 col-form-label">Sort Order</label>
    <div class="col-lg-9">
        <input type="number" class="form-control @error('sort_order') is-invalid @enderror" id="sort_order"
            name="sort_order" min="0" value="{{ old('sort_order', $facility->sort_order ?? 0) }}" required>
        <small class="text-muted d-block mt-1">Lower numbers appear first on the public Facilities page.</small>
        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="mb-4 row align-items-start">
    <label for="is_active" class="form-label col-lg-3 col-form-label">Status</label>
    <div class="col-lg-9">
        <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active" required>
            <option value="1" @selected(old('is_active', isset($facility) ? (int) $facility->is_active : 1) == 1)>Active</option>
            <option value="0" @selected(old('is_active', isset($facility) ? (int) $facility->is_active : 1) == 0)>Inactive</option>
        </select>
        @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="col-12">
    <button type="submit" class="btn btn-primary hstack gap-2 float-end">
        <i class="ti ti-send fs-4"></i>{{ $editing ? 'Save Changes' : 'Submit' }}
    </button>
    <a href="{{ route('admin.facilities.index') }}" class="btn btn-outline-secondary float-end me-2">Cancel</a>
</div>
