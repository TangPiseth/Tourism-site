@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h2 fw-bold text-warning mb-4">
        <i class="fas fa-edit me-2"></i>Edit Review
    </h1>

    <form action="{{ route('admin.reviews.update', $review) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <div class="col-md-6">
                <!-- Review Type Selection -->
                <div class="mb-3">
                    <label class="form-label">Review Type</label>
                    <select name="reviewable_type" class="form-select" id="reviewable-type" required>
                        <option value="App\Models\Accommodation" {{ $review->reviewable_type === 'App\Models\Accommodation' ? 'selected' : '' }}>Accommodation</option>
                        <option value="App\Models\Province" {{ $review->reviewable_type === 'App\Models\Province' ? 'selected' : '' }}>Province</option>
                        <option value="App\Models\Attraction" {{ $review->reviewable_type === 'App\Models\Attraction' ? 'selected' : '' }}>Attraction</option>
                    </select>
                </div>

                <!-- Accommodation Selection -->
                <div class="mb-3" id="accommodation-section" {{ $review->reviewable_type !== 'App\Models\Accommodation' ? 'style=display:none;' : '' }}>
                    <label class="form-label">Accommodation</label>
                    <select name="reviewable_id" class="form-select accommodation-select">
                        @foreach($accommodations as $acc)
                            <option value="{{ $acc->id }}" 
                                {{ $review->reviewable_type === 'App\Models\Accommodation' && $acc->id == $review->reviewable_id ? 'selected' : '' }}>
                                {{ $acc->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Province Selection -->
                <div class="mb-3" id="province-section" {{ $review->reviewable_type !== 'App\Models\Province' ? 'style=display:none;' : '' }}>
                    <label class="form-label">Province</label>
                    <select name="reviewable_id" class="form-select province-select">
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}" 
                                {{ $review->reviewable_type === 'App\Models\Province' && $province->id == $review->reviewable_id ? 'selected' : '' }}>
                                {{ $province->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Attraction Selection -->
                <div class="mb-3" id="attraction-section" {{ $review->reviewable_type !== 'App\Models\Attraction' ? 'style=display:none;' : '' }}>
                    <label class="form-label">Attraction</label>
                    <select name="reviewable_id" class="form-select attraction-select">
                        @foreach($attractions as $attraction)
                            <option value="{{ $attraction->id }}" 
                                {{ $review->reviewable_type === 'App\Models\Attraction' && $attraction->id == $review->reviewable_id ? 'selected' : '' }}>
                                {{ $attraction->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">User Name</label>
                    <input type="text" name="user_name" class="form-control" value="{{ $review->user_name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rating (1-5)</label>
                    <input type="number" name="rating" class="form-control" 
                           value="{{ $review->rating }}" min="1" max="5" required>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Review Content</label>
            <textarea name="content" class="form-control" rows="4" required>{{ $review->content }}</textarea>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-warning">Update Review</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('reviewable-type');
        const accommodationSection = document.getElementById('accommodation-section');
        const provinceSection = document.getElementById('province-section');
        const attractionSection = document.getElementById('attraction-section');
        
        // Show/hide sections based on current selection
        function updateSections() {
            const value = typeSelect.value;
            
            accommodationSection.style.display = 'none';
            provinceSection.style.display = 'none';
            attractionSection.style.display = 'none';
            
            if (value === 'App\Models\Accommodation') {
                accommodationSection.style.display = 'block';
            } else if (value === 'App\Models\Province') {
                provinceSection.style.display = 'block';
            } else if (value === 'App\Models\Attraction') {
                attractionSection.style.display = 'block';
            }
        }
        
        // Initial setup
        updateSections();
        
        // Listen for changes
        typeSelect.addEventListener('change', updateSections);
    });
</script>
@endsection