@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h2 fw-bold text-success mb-4">
        <i class="fas fa-plus-circle me-2"></i>New Accommodation
    </h1>

    <form action="{{ route('admin.accommodations.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Accommodation Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Province</label>
                    <select name="province_id" class="form-select @error('province_id') is-invalid @enderror" required>
                        <option value="">Select Province</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}">{{ $province->name }}</option>
                        @endforeach
                    </select>
                    @error('province_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Price Per Night ($)</label>
                    <input type="number" step="0.01" name="price_per_night" 
                           class="form-control @error('price_per_night') is-invalid @enderror" required>
                    @error('price_per_night')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Rating (0-5)</label>
                    <input type="number" step="0.1" min="0" max="5" name="rating" 
                           class="form-control @error('rating') is-invalid @enderror" required>
                    @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Main Image</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" required>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Amenities (comma separated)</label>
            <textarea name="amenities" class="form-control @error('amenities') is-invalid @enderror" 
                      rows="3" required></textarea>
            @error('amenities')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                      rows="5" required></textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Travel Tips</label>
            <textarea name="tips" class="form-control @error('tips') is-invalid @enderror" 
                      rows="3" required></textarea>
            @error('tips')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.accommodations.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-success">Create Accommodation</button>
        </div>
    </form>
</div>
@endsection