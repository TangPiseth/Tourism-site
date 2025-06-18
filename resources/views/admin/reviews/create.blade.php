@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="h2 fw-bold text-warning mb-4">
        <i class="fas fa-plus-circle me-2"></i>New Review
    </h1>

    <form action="{{ route('admin.reviews.store') }}" method="POST">
        @csrf

        <div class="row g-4">
            <div class="col-md-6">
                <!-- Review Type Selection -->
                <div class="mb-3">
                    <label class="form-label">Review Type</label>
                    <select name="reviewable_type" class="form-select" id="reviewable-type" required>
                        <option value="">Select Review Type</option>
                        <option value="App\Models\Accommodation">Accommodation</option>
                        <option value="App\Models\Province">Province</option>
                        <option value="App\Models\Attraction">Attraction</option>
                    </select>
                </div>

                <!-- Accommodation Selection -->
                <div class="mb-3" id="accommodation-section">
                    <label class="form-label">Accommodation</label>
                    <select name="reviewable_id" class="form-select accommodation-select">
                        @foreach($accommodations as $acc)
                            <option value="{{ $acc->id }}">{{ $acc->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Province Selection -->
                <div class="mb-3 d-none" id="province-section">
                    <label class="form-label">Province</label>
                    <select name="reviewable_id" class="form-select province-select">
                        @foreach($provinces as $province)
                            <option value="{{ $province->id }}">{{ $province->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Attraction Selection -->
                <div class="mb-3 d-none" id="attraction-section">
                    <label class="form-label">Attraction</label>
                    <select name="reviewable_id" class="form-select attraction-select">
                        @foreach($attractions as $attraction)
                            <option value="{{ $attraction->id }}">{{ $attraction->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">User Name</label>
                    <input type="text" name="user_name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rating (1-5)</label>
                    <input type="number" name="rating" class="form-control" min="1" max="5" required>
                </div>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Review Content</label>
            <textarea name="content" class="form-control" rows="4" required></textarea>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.reviews.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-warning">Create Review</button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const typeSelect = document.getElementById('reviewable-type');
        const accommodationSection = document.getElementById('accommodation-section');
        const provinceSection = document.getElementById('province-section');
        const attractionSection = document.getElementById('attraction-section');
        
        // Hide all sections initially except accommodation
        accommodationSection.classList.remove('d-none');
        provinceSection.classList.add('d-none');
        attractionSection.classList.add('d-none');
        
        typeSelect.addEventListener('change', function() {
            const value = this.value;
            
            // Reset all sections
            accommodationSection.classList.add('d-none');
            provinceSection.classList.add('d-none');
            attractionSection.classList.add('d-none');
            
            // Show selected section
            if (value === 'App\Models\Accommodation') {
                accommodationSection.classList.remove('d-none');
            } else if (value === 'App\Models\Province') {
                provinceSection.classList.remove('d-none');
            } else if (value === 'App\Models\Attraction') {
                attractionSection.classList.remove('d-none');
            }
        });
    });
</script>
@endsection