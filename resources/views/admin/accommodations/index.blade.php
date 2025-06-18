@extends('layouts.app')

@section('content')
<div class="container py-5">
    <!-- Header Section -->
    <div class="row align-items-center mb-5">
        <div class="col-auto">
            <a href="/admin/dashboard" class="btn btn-outline-secondary rounded-pill px-3 py-2 shadow-sm">
                <i class="fas fa-arrow-left me-2"></i>Dashboard
            </a>
        </div>
        <div class="col text-center">
            <h1 class="display-5 fw-bold text-success mb-0">
                <i class="fas fa-hotel me-2"></i>Manage Accommodations
            </h1>
            <p class="text-muted mt-2 date">{{ date('F j, Y') }}</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('admin.accommodations.create') }}" 
               class="btn btn-success rounded-pill px-4 py-2 shadow-sm">
                <i class="fas fa-plus-circle me-2"></i>New Accommodation
            </a>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-body p-3">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" id="accommodationSearch" class="form-control border-start-0" 
                               placeholder="Search accommodations...">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-md-end gap-2 flex-wrap">
                        <select class="form-select" id="sortAccommodations" style="width: auto">
                            <option value="name">Sort by Name</option>
                            <option value="rating">Sort by Rating</option>
                            <option value="price">Sort by Price</option>
                        </select>
                        
                        <select class="form-select hidden" id="filterType" style="width: auto">
                            <option value="">All Types</option>
                            @foreach($accommodations->pluck('type')->unique() as $type)
                                <option value="{{ strtolower($type) }}">{{ $type }}</option>
                            @endforeach
                        </select>
                        
                        <select class="form-select" id="filterProvince" style="width: auto">
                            <option value="">All Provinces</option>
                            @foreach($accommodations->pluck('province.name')->unique() as $province)
                                <option value="{{ strtolower($province) }}">{{ $province }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Summary Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card bg-success text-white border-0 shadow h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-white p-3 me-3">
                            <i class="fas fa-hotel text-success fa-2x"></i>
                        </div>
                        <div>
                            <h3 class="h2 mb-0 fw-bold">{{ count($accommodations) }}</h3>
                            <p class="mb-0">Total Accommodations</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-warning text-dark border-0 shadow h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-white p-3 me-3">
                            <i class="fas fa-star text-warning fa-2x"></i>
                        </div>
                        <div>
                            <h3 class="h2 mb-0 fw-bold">{{ number_format($accommodations->avg('rating'), 1) }}</h3>
                            <p class="mb-0">Avg. Rating</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-primary text-white border-0 shadow h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-white p-3 me-3">
                            <i class="fas fa-dollar-sign text-primary fa-2x"></i>
                        </div>
                        <div>
                            <h3 class="h2 mb-0 fw-bold">${{ number_format($accommodations->avg('price_per_night'), 2) }}</h3>
                            <p class="mb-0">Avg. Price/Night</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Accommodations Grid -->
    <div class="row g-4" id="accommodationsContainer">
        @foreach($accommodations as $accommodation)
        <div class="col-12 col-md-6 col-lg-4 accommodation-card" 
             data-name="{{ strtolower($accommodation->name) }}"
             data-rating="{{ $accommodation->rating }}"
             data-price="{{ $accommodation->price_per_night }}"
             data-type="{{ strtolower($accommodation->type) }}"
             data-province="{{ strtolower($accommodation->province->name) }}">
            <div class="card h-100 border-0 shadow hover-shadow transition-300 rounded-4 overflow-hidden">
                <div class="position-relative accommodation-image-container">
                    <img src="{{ asset('storage/' . $accommodation->image_path) }}" 
                         class="accommodation-image card-img-top" 
                         alt="{{ $accommodation->name }}"
                         style="height: 220px; object-fit: cover;">
                    
                    <div class="position-absolute top-0 start-0 m-3">
                        <div class="badge bg-success p-2 rounded-pill shadow">
                            {{ $accommodation->province->name }}
                        </div>
                    </div>
                    
                    <div class="position-absolute top-0 end-0 m-3">
                        <div class="badge bg-warning text-dark p-2 rounded-pill shadow">
                            <i class="fas fa-star text-white me-1"></i>
                            <strong>{{ $accommodation->rating }}</strong>
                        </div>
                    </div>
                    
                    <div class="position-absolute bottom-0 start-0 w-100 accommodation-gradient p-3">
                        <h2 class="h4 fw-bold text-white mb-0">{{ $accommodation->name }}</h2>
                        <span class="badge bg-info rounded-pill">{{ $accommodation->type }}</span>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Price Per Night -->
                    <div class="text-center mb-4">
                        <div class="bg-light rounded-pill py-2 px-3 d-inline-block">
                            <span class="fw-bold fs-4 text-primary">${{ number_format($accommodation->price_per_night, 2) }}</span>
                            <span class="text-muted">/ night</span>
                        </div>
                    </div>
                    
                    <!-- Amenities -->
                    <div class="mb-3">
                        <h3 class="d-flex align-items-center">
                            <span class="badge bg-success rounded-pill me-2">
                                <i class="fas fa-wifi"></i>
                            </span>
                            <span class="h6 fw-bold mb-0">Key Amenities</span>
                        </h3>
                        <div class="ps-4 mt-2">
                            <div class="d-flex flex-wrap gap-2">
                                @foreach(explode(', ', $accommodation->amenities) as $amenity)
                                <span class="badge bg-light text-dark border">{{ $amenity }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    
                    <!-- Traveler Tips -->
                    <div class="mb-3">
                        <h3 class="d-flex align-items-center">
                            <span class="badge bg-warning text-dark rounded-pill me-2">
                                <i class="fas fa-lightbulb"></i>
                            </span>
                            <span class="h6 fw-bold mb-0">Traveler Tips</span>
                        </h3>
                        <p class="text-muted mb-0 ps-4">{{ Str::limit($accommodation->tips, 100) }}</p>
                    </div>
                    
                    <!-- Description -->
                    <div>
                        <h3 class="d-flex align-items-center">
                            <span class="badge bg-info rounded-pill me-2">
                                <i class="fas fa-align-left"></i>
                            </span>
                            <span class="h6 fw-bold mb-0">Description</span>
                        </h3>
                        <p class="text-muted mb-0 ps-4">{{ Str::limit($accommodation->description, 120) }}</p>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 p-3">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.accommodations.edit', $accommodation) }}" 
                           class="btn btn-outline-success flex-grow-1">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        
                        <form method="POST" action="{{ route('admin.accommodations.destroy', $accommodation) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Delete this accommodation?')">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                    </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div class="modal fade" id="deleteModal{{ $accommodation->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle me-2"></i>Confirm Delete
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="text-center mb-4">
                            <i class="fas fa-trash-alt fa-3x text-danger mb-3"></i>
                            <h4>Delete {{ $accommodation->name }}?</h4>
                            <p class="text-muted">This action cannot be undone and all associated data will be permanently removed.</p>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form method="POST" action="{{ route('admin.accommodations.destroy', $accommodation) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>Delete Permanently
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    
    <!-- No Results Message -->
    <div id="noResults" class="text-center py-5 d-none">
        <div class="py-5">
            <i class="fas fa-search fa-3x text-muted mb-3"></i>
            <h3 class="text-muted">No accommodations found</h3>
            <p>Try adjusting your search criteria</p>
            <button id="clearFilters" class="btn btn-outline-success mt-3">
                <i class="fas fa-times me-2"></i>Clear All Filters
            </button>
        </div>
    </div>

    <!-- User Info -->
    <div class="mt-5 text-center text-muted small">
        <p>
            <i class="fas fa-user-circle me-1"></i>
            Logged in as: {{ Auth::user()->name ?? 'TangPisethnow' }}
        </p>
    </div>
</div>

<style>
.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.15) !important;
}

.transition-300 {
    transition: all 0.3s ease;
}

.accommodation-gradient {
    background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
}

.accommodation-image-container {
    overflow: hidden;
}

.accommodation-image {
    transition: transform 0.5s ease;
}

.hover-shadow:hover .accommodation-image {
    transform: scale(1.05);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('accommodationSearch');
    const sortSelect = document.getElementById('sortAccommodations');
    const filterTypeSelect = document.getElementById('filterType');
    const filterProvinceSelect = document.getElementById('filterProvince');
    const clearFiltersBtn = document.getElementById('clearFilters');
    const accommodationsContainer = document.getElementById('accommodationsContainer');
    const noResults = document.getElementById('noResults');
    const accommodationCards = document.querySelectorAll('.accommodation-card');
    
    // Search and filter functionality
    searchInput.addEventListener('keyup', applyFilters);
    sortSelect.addEventListener('change', applyFilters);
    filterTypeSelect.addEventListener('change', applyFilters);
    filterProvinceSelect.addEventListener('change', applyFilters);
    
    // Clear filters button
    clearFiltersBtn.addEventListener('click', clearFilters);
    
    function clearFilters() {
        searchInput.value = '';
        sortSelect.value = 'name';
        filterTypeSelect.value = '';
        filterProvinceSelect.value = '';
        applyFilters();
    }
    
    function applyFilters() {
        const searchValue = searchInput.value.toLowerCase();
        const typeFilter = filterTypeSelect.value.toLowerCase();
        const provinceFilter = filterProvinceSelect.value.toLowerCase();
        let visibleCount = 0;
        
        // Apply filters
        accommodationCards.forEach(card => {
            const accommodationName = card.getAttribute('data-name');
            const accommodationType = card.getAttribute('data-type');
            const accommodationProvince = card.getAttribute('data-province');
            
            // Check if matches search and filters
            const matchesSearch = accommodationName.includes(searchValue);
            const matchesType = typeFilter === '' || accommodationType === typeFilter;
            const matchesProvince = provinceFilter === '' || accommodationProvince === provinceFilter;
            
            // Show or hide based on combined criteria
            if (matchesSearch && matchesType && matchesProvince) {
                card.classList.remove('d-none');
                visibleCount++;
            } else {
                card.classList.add('d-none');
            }
        });
        
        // Show/hide no results message
        if (visibleCount === 0) {
            noResults.classList.remove('d-none');
        } else {
            noResults.classList.add('d-none');
        }
        
        // Sort visible cards
        sortCards();
    }
    
    function sortCards() {
        const sortBy = sortSelect.value;
        const cardsArray = Array.from(accommodationCards).filter(card => !card.classList.contains('d-none'));
        
        cardsArray.sort((a, b) => {
            if (sortBy === 'name') {
                return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
            } else if (sortBy === 'rating') {
                return parseFloat(b.getAttribute('data-rating')) - parseFloat(a.getAttribute('data-rating'));
            } else if (sortBy === 'price') {
                return parseFloat(a.getAttribute('data-price')) - parseFloat(b.getAttribute('data-price'));
            }
        });
        
        // Remove all visible cards first
        cardsArray.forEach(card => {
            card.remove();
        });
        
        // Append sorted cards
        cardsArray.forEach(card => {
            accommodationsContainer.appendChild(card);
        });
    }
});
</script>
@endsection