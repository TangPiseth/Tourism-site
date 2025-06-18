@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h2 fw-bold text-info mb-4">
        <i class="fas fa-plus-circle me-2"></i>New Province
    </h1>

    <form action="{{ route('admin.provinces.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Province Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug (URL Identifier)</label>
                    <input type="text" name="slug" class="form-control @error('slug') is-invalid @enderror" required>
                    @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Main Image</label>
                    <input type="file" name="image" class="form-control @error('image') is-invalid @enderror" required>
                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Visitor Rating (0-5)</label>
                    <input type="number" step="0.1" min="0" max="5" name="visitor_rating" 
                           class="form-control @error('visitor_rating') is-invalid @enderror" required>
                    @error('visitor_rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Population</label>
                    <input type="number" name="population" class="form-control @error('population') is-invalid @enderror" required>
                    @error('population')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Local Language</label>
                    <input type="text" name="local_language" class="form-control @error('local_language') is-invalid @enderror" required>
                    @error('local_language')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Emergency Numbers</label>
                    <input type="text" name="emergency_numbers" class="form-control @error('emergency_numbers') is-invalid @enderror" required>
                    @error('emergency_numbers')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="3" required></textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Key Highlights</label>
            <textarea name="highlights" class="form-control @error('highlights') is-invalid @enderror" rows="2" required></textarea>
            @error('highlights')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Climate Change Impact</label>
                    <textarea name="climate_change_impact" class="form-control @error('climate_change_impact') is-invalid @enderror" rows="2" required></textarea>
                    @error('climate_change_impact')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Weather Information</label>
                    <textarea name="weather" class="form-control @error('weather') is-invalid @enderror" rows="2" required></textarea>
                    @error('weather')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Transportation Options</label>
                    <textarea name="transportation_options" class="form-control @error('transportation_options') is-invalid @enderror" rows="2" required></textarea>
                    @error('transportation_options')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Local Cuisine</label>
                    <textarea name="local_cuisine" class="form-control @error('local_cuisine') is-invalid @enderror" rows="2" required></textarea>
                    @error('local_cuisine')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Cultural Events</label>
            <textarea name="cultural_events" class="form-control @error('cultural_events') is-invalid @enderror" rows="2" required></textarea>
            @error('cultural_events')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Safety Tips</label>
            <textarea name="safety_tips" class="form-control @error('safety_tips') is-invalid @enderror" rows="2" required></textarea>
            @error('safety_tips')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Travel Tips</label>
            <textarea name="travel_tips" class="form-control @error('travel_tips') is-invalid @enderror" rows="2" required></textarea>
            @error('travel_tips')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.provinces.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-info">Create Province</button>
        </div>
    </form>
</div>
@endsection