@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h2 fw-bold text-success mb-4">
        <i class="fas fa-edit me-2"></i>Edit Accommodation
    </h1>

    <form action="{{ route('admin.accommodations.update', $accommodation) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Accommodation Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $accommodation->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Province</label>
                    <select name="province_id" class="form-select @error('province_id') is-invalid @enderror" required>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}" 
                                {{ $accommodation->province_id == $province->id ? 'selected' : '' }}>
                                {{ $province->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('province_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Price Per Night ($)</label>
                    <input type="number" step="0.01" name="price_per_night" 
                           class="form-control @error('price_per_night') is-invalid @enderror" 
                           value="{{ old('price_per_night', $accommodation->price_per_night) }}" required>
                    @error('price_per_night')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Rating (0-5)</label>
                    <input type="number" step="0.1" min="0" max="5" name="rating" 
                           class="form-control @error('rating') is-invalid @enderror" 
                           value="{{ old('rating', $accommodation->rating) }}" required>
                    @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Main Image</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if($accommodation->image_path)
                        <div class="mt-2">
                            <img src="{{ asset('storage/' . $accommodation->image_path) }}" 
                                 class="img-thumbnail" 
                                 width="150"
                                 alt="Current image">
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Amenities (comma separated)</label>
            <textarea name="amenities" class="form-control @error('amenities') is-invalid @enderror" 
                      rows="3" required>{{ old('amenities', $accommodation->amenities) }}</textarea>
            @error('amenities')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                      rows="5" required>{{ old('description', $accommodation->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Travel Tips</label>
            <textarea name="tips" class="form-control @error('tips') is-invalid @enderror" 
                      rows="3" required>{{ old('tips', $accommodation->tips) }}</textarea>
            @error('tips')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.accommodations.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-success">Update Accommodation</button>
        </div>
    </form>
</div>
@endsection