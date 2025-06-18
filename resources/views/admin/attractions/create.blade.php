@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h2 fw-bold text-primary mb-4">
        <i class="fas fa-plus-circle me-2"></i>Create New Attraction
    </h1>

    <form action="{{ route('admin.attractions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <!-- Left Column -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Attraction Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Province</label>
                    <select name="province_id" class="form-select @error('province_id') is-invalid @enderror" required>
                        <option value="">Select Province</option>
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}" 
                                {{ old('province_id') == $province->id ? 'selected' : '' }}>
                                {{ $province->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('province_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <input type="text" name="type" class="form-control @error('type') is-invalid @enderror"
                           value="{{ old('type') }}" required>
                    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Entry Fee ($)</label>
                    <input type="number" step="0.01" name="entry_fee" 
                           class="form-control @error('entry_fee') is-invalid @enderror"
                           value="{{ old('entry_fee') }}" required>
                    @error('entry_fee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Visitor Rating (0-5)</label>
                    <input type="number" step="0.1" min="0" max="5" name="visitor_rating" 
                           class="form-control @error('visitor_rating') is-invalid @enderror"
                           value="{{ old('visitor_rating') }}" required>
                    @error('visitor_rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Opening Hours</label>
                    <input type="text" name="opening_hours" class="form-control @error('opening_hours') is-invalid @enderror"
                           value="{{ old('opening_hours') }}" placeholder="Example: 8:00 AM - 5:00 PM" required>
                    @error('opening_hours')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Attraction Image</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Tips</label>
                    <textarea name="tips" class="form-control @error('tips') is-invalid @enderror" 
                              rows="3" required>{{ old('tips') }}</textarea>
                    @error('tips')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <!-- Full-width Field -->
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                      rows="5" required>{{ old('description') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.attractions.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Create Attraction</button>
        </div>
    </form>
</div>
@endsection