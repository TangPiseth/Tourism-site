@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h2 fw-bold text-info mb-4">
        <i class="fas fa-edit me-2"></i>Edit Province: {{ $province->name }}
    </h1>

    <form action="{{ route('admin.provinces.update', $province) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Province Name</label>
                    <input type="text" name="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $province->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug (URL Identifier)</label>
                    <input type="text" name="slug" 
                           class="form-control @error('slug') is-invalid @enderror" 
                           value="{{ old('slug', $province->slug) }}" required>
                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Main Image</label>
                    <img src="{{ asset('storage/' . $province->image_path) }}" 
                         class="img-thumbnail d-block mb-2" 
                         style="max-width: 200px">
                    <input type="file" name="image" 
                           class="form-control @error('image') is-invalid @enderror">
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Visitor Rating (0-5)</label>
                    <input type="number" step="0.1" min="0" max="5" name="visitor_rating"
                           class="form-control @error('visitor_rating') is-invalid @enderror"
                           value="{{ old('visitor_rating', $province->visitor_rating) }}" required>
                    @error('visitor_rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Population</label>
                    <input type="number" name="population" 
                           class="form-control @error('population') is-invalid @enderror"
                           value="{{ old('population', $province->population) }}" required>
                    @error('population')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Local Language</label>
                    <input type="text" name="local_language" 
                           class="form-control @error('local_language') is-invalid @enderror"
                           value="{{ old('local_language', $province->local_language) }}" required>
                    @error('local_language')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                      rows="3" required>{{ old('description', $province->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Key Highlights</label>
            <textarea name="highlights" class="form-control @error('highlights') is-invalid @enderror" 
                      rows="2" required>{{ old('highlights', $province->highlights) }}</textarea>
            @error('highlights')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Climate Change Impact</label>
                    <textarea name="climate_change_impact" class="form-control @error('climate_change_impact') is-invalid @enderror" 
                              rows="2" required>{{ old('climate_change_impact', $province->climate_change_impact) }}</textarea>
                    @error('climate_change_impact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Weather Information</label>
                    <textarea name="weather" class="form-control @error('weather') is-invalid @enderror" 
                              rows="2" required>{{ old('weather', $province->weather) }}</textarea>
                    @error('weather')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Transportation Options</label>
                    <textarea name="transportation_options" class="form-control @error('transportation_options') is-invalid @enderror" 
                              rows="2" required>{{ old('transportation_options', $province->transportation_options) }}</textarea>
                    @error('transportation_options')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Local Cuisine</label>
                    <textarea name="local_cuisine" class="form-control @error('local_cuisine') is-invalid @enderror" 
                              rows="2" required>{{ old('local_cuisine', $province->local_cuisine) }}</textarea>
                    @error('local_cuisine')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Cultural Events</label>
            <textarea name="cultural_events" class="form-control @error('cultural_events') is-invalid @enderror" 
                      rows="2" required>{{ old('cultural_events', $province->cultural_events) }}</textarea>
            @error('cultural_events')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Safety Tips</label>
            <textarea name="safety_tips" class="form-control @error('safety_tips') is-invalid @enderror" 
                      rows="2" required>{{ old('safety_tips', $province->safety_tips) }}</textarea>
            @error('safety_tips')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Travel Tips</label>
            <textarea name="travel_tips" class="form-control @error('travel_tips') is-invalid @enderror" 
                      rows="2" required>{{ old('travel_tips', $province->travel_tips) }}</textarea>
            @error('travel_tips')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Emergency Numbers</label>
            <input type="text" name="emergency_numbers" 
                   class="form-control @error('emergency_numbers') is-invalid @enderror"
                   value="{{ old('emergency_numbers', $province->emergency_numbers) }}" required>
            @error('emergency_numbers')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.provinces.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-info">Update Province</button>
        </div>
    </form>
</div>
@endsection