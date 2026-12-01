@php($editing = isset($facility))

@if ($editing)
    <div class="mb-4">
        <label class="form-label">Current image</label>
        <div>
            <img src="{{ asset('storage/' . $facility->image_path) }}" alt="{{ $facility->name }}" width="320" height="210"
                class="rounded-3 object-fit-cover border">
        </div>
    </div>
@endif

<div class="mb-4">
    <label for="image" class="form-label">{{ $editing ? 'Replace image (optional)' : 'Facility image' }}</label>
    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image"
        accept="image/jpeg,image/png,image/webp" {{ $editing ? '' : 'required' }}>
    <div class="form-text">JPEG, PNG, or WebP. Maximum file size 2 MB.</div>
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<input type="hidden" name="compress_image_submitted" value="1">
<div class="mb-4 form-check form-switch">
    <input class="form-check-input" type="checkbox" name="compress_image" id="compress_image" value="1" checked>
    <label class="form-check-label" for="compress_image">Compress image on upload</label>
</div>

<div class="mb-4">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
        maxlength="255" value="{{ old('name', $facility->name ?? '') }}" required>
    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="caption" class="form-label">Caption</label>
    <input type="text" class="form-control @error('caption') is-invalid @enderror" id="caption" name="caption"
        maxlength="160" value="{{ old('caption', $facility->caption ?? '') }}"
        placeholder="A short line shown below the facility name">
    @error('caption')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="description" class="form-label">Description</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
        rows="5" maxlength="2000" placeholder="Explain what is available and how visitors can use it">{{ old('description', $facility->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label for="location" class="form-label">Location</label>
    <input type="text" class="form-control @error('location') is-invalid @enderror" id="location" name="location"
        maxlength="255" value="{{ old('location', $facility->location ?? '') }}"
        placeholder="Example: Customer Service, Ground Floor">
    @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="row">
    <div class="col-md-6 mb-4">
        <label for="sort_order" class="form-label">Sort order</label>
        <input type="number" class="form-control @error('sort_order') is-invalid @enderror" id="sort_order"
            name="sort_order" min="0" value="{{ old('sort_order', $facility->sort_order ?? 0) }}" required>
        @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-4">
        <label for="is_active" class="form-label">Status</label>
        <select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active" required>
            <option value="1" @selected(old('is_active', isset($facility) ? (int) $facility->is_active : 1) == 1)>Active</option>
            <option value="0" @selected(old('is_active', isset($facility) ? (int) $facility->is_active : 1) == 0)>Inactive</option>
        </select>
        @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

<div class="d-flex justify-content-end gap-2">
    <a href="{{ route('admin.facilities.index') }}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" class="btn btn-primary">
        <i class="ti ti-device-floppy me-1"></i>{{ $editing ? 'Save changes' : 'Save facility' }}
    </button>
</div>
