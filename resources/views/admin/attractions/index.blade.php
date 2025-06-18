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
            <h1 class="display-5 fw-bold text-primary mb-0">
                <i class="fas fa-landmark me-2"></i>Cambodia's Top Attractions
            </h1>
            <p class="text-muted mt-2 date">{{ date('F j, Y') }}</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('admin.attractions.create') }}" 
               class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">
                <i class="fas fa-plus-circle me-2"></i>New Attraction
            </a>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-body p-3">
            <div class="row g-3 align-items-center">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" id="attractionSearch" class="form-control border-start-0" 
                               placeholder="Search attractions...">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-md-end gap-2 flex-wrap">
                        <select class="form-select" id="sortAttractions" style="width: auto">
                            <option value="name">Sort by Name</option>
                            <option value="rating">Sort by Rating</option>
                            <option value="fee">Sort by Entry Fee</option>
                        </select>
                        
                        <select class="form-select" id="filterType" style="width: auto">
                            <option value="">All Types</option>
                            @foreach($attractions->pluck('type')->unique() as $type)
                                <option value="{{ strtolower($type) }}">{{ $type }}</option>
                            @endforeach
                        </select>
                        
                        <select class="form-select" id="filterProvince" style="width: auto">
                            <option value="">All Provinces</option>
                            @foreach($attractions->pluck('province.name')->unique() as $province)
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
            <div class="card bg-primary text-white border-0 shadow h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-white p-3 me-3">
                            <i class="fas fa-landmark text-primary fa-2x"></i>
                        </div>
                        <div>
                            <h3 class="h2 mb-0 fw-bold">{{ count($attractions) }}</h3>
                            <p class="mb-0">Total Attractions</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white border-0 shadow h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center">
                        <div class="rounded-circle bg-white p-3 me-3">
                            <i class="fas fa-star text-success fa-2x"></i>
                        </div>
                        <div>
                            <h3 class="h2 mb-0 fw-bold">{{ number_format($attractions->avg('visitor_rating'), 1) }}</h3>
                            <p class="mb-0">Avg. Rating</p>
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
                            <i class="fas fa-dollar-sign text-warning fa-2x"></i>
                        </div>
                        <div>
                            <h3 class="h2 mb-0 fw-bold">${{ number_format($attractions->avg('entry_fee'), 2) }}</h3>
                            <p class="mb-0">Avg. Entry Fee</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attractions Grid -->
    <div class="row g-4" id="attractionsContainer">
        @foreach($attractions as $attraction)
        <div class="col-12 col-md-6 col-lg-4 attraction-card" 
             data-name="{{ strtolower($attraction->name) }}"
             data-rating="{{ $attraction->visitor_rating }}"
             data-fee="{{ $attraction->entry_fee }}"
             data-type="{{ strtolower($attraction->type) }}"
             data-province="{{ strtolower($attraction->province->name) }}">
            <div class="card h-100 border-0 shadow hover-shadow transition-300 rounded-4 overflow-hidden">
                <div class="position-relative attraction-image-container">
                    <img src="{{ asset('storage/' . $attraction->image_path) }}" 
                         class="attraction-image card-img-top" 
                         alt="{{ $attraction->name }}"
                         style="height: 220px; object-fit: cover;">
                    
                    <div class="position-absolute top-0 start-0 m-3">
                        <div class="badge bg-primary p-2 rounded-pill shadow">
                            {{ $attraction->province->name }}
                        </div>
                    </div>
                    
                    <div class="position-absolute top-0 end-0 m-3">
                        <div class="badge bg-light text-dark p-2 rounded-pill shadow">
                            <i class="fas fa-star text-warning me-1"></i>
                            <strong>{{ $attraction->visitor_rating }}</strong>/5
                        </div>
                    </div>
                    
                    <div class="position-absolute bottom-0 start-0 w-100 attraction-gradient p-3">
                        <h2 class="h4 fw-bold text-white mb-0">{{ $attraction->name }}</h2>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Type and Fee -->
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-3 text-center h-100">
                                <div class="text-info"><i class="fas fa-tag fa-lg"></i></div>
                                <h5 class="mt-2 mb-0 fw-bold text-truncate" title="{{ $attraction->type }}">{{ $attraction->type }}</h5>
                                <div class="small text-muted">Type</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-3 text-center h-100">
                                <div class="text-warning"><i class="fas fa-coins fa-lg"></i></div>
                                <h5 class="mt-2 mb-0 fw-bold">${{ number_format($attraction->entry_fee, 2) }}</h5>
                                <div class="small text-muted">Entry Fee</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Opening Hours -->
                    <div class="mb-3">
                        <h3 class="d-flex align-items-center">
                            <span class="badge bg-primary rounded-pill me-2">
                                <i class="fas fa-clock"></i>
                            </span>
                            <span class="h6 fw-bold mb-0">Opening Hours</span>
                        </h3>
                        <p class="text-muted mb-0 ps-4">{{ $attraction->opening_hours }}</p>
                    </div>
                    
                    <!-- Visitor Tips -->
                    <div class="mb-3">
                        <h3 class="d-flex align-items-center">
                            <span class="badge bg-success rounded-pill me-2">
                                <i class="fas fa-lightbulb"></i>
                            </span>
                            <span class="h6 fw-bold mb-0">Visitor Tips</span>
                        </h3>
                        <p class="text-muted mb-0 ps-4">{{ Str::limit($attraction->tips, 100) }}</p>
                    </div>
                    
                    <!-- Description -->
                    <div>
                        <h3 class="d-flex align-items-center">
                            <span class="badge bg-info rounded-pill me-2">
                                <i class="fas fa-align-left"></i>
                            </span>
                            <span class="h6 fw-bold mb-0">Description</span>
                        </h3>
                        <p class="text-muted mb-0 ps-4">{{ Str::limit($attraction->description, 120) }}</p>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 p-3">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.attractions.edit', $attraction) }}" 
                           class="btn btn-outline-primary flex-grow-1">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        
                        <form method="POST" action="{{ route('admin.attractions.destroy', $attraction) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Delete this attraction?')">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                    </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div class="modal fade" id="deleteModal{{ $attraction->id }}" tabindex="-1" aria-hidden="true">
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
                            <h4>Delete {{ $attraction->name }}?</h4>
                            <p class="text-muted">This action cannot be undone and all associated data will be permanently removed.</p>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form method="POST" action="{{ route('admin.attractions.destroy', $attraction) }}">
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
            <h3 class="text-muted">No attractions found</h3>
            <p>Try adjusting your search criteria</p>
            <button id="clearFilters" class="btn btn-outline-primary mt-3">
                <i class="fas fa-times me-2"></i>Clear All Filters
            </button>
        </div>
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

.attraction-gradient {
    background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
}

.attraction-image-container {
    overflow: hidden;
}

.attraction-image {
    transition: transform 0.5s ease;
}

.hover-shadow:hover .attraction-image {
    transform: scale(1.05);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('attractionSearch');
    const sortSelect = document.getElementById('sortAttractions');
    const filterTypeSelect = document.getElementById('filterType');
    const filterProvinceSelect = document.getElementById('filterProvince');
    const clearFiltersBtn = document.getElementById('clearFilters');
    const attractionsContainer = document.getElementById('attractionsContainer');
    const noResults = document.getElementById('noResults');
    const attractionCards = document.querySelectorAll('.attraction-card');
    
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
        attractionCards.forEach(card => {
            const attractionName = card.getAttribute('data-name');
            const attractionType = card.getAttribute('data-type');
            const attractionProvince = card.getAttribute('data-province');
            
            // Check if matches search and filters
            const matchesSearch = attractionName.includes(searchValue);
            const matchesType = typeFilter === '' || attractionType === typeFilter;
            const matchesProvince = provinceFilter === '' || attractionProvince === provinceFilter;
            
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
        const cardsArray = Array.from(attractionCards).filter(card => !card.classList.contains('d-none'));
        
        cardsArray.sort((a, b) => {
            if (sortBy === 'name') {
                return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
            } else if (sortBy === 'rating') {
                return parseFloat(b.getAttribute('data-rating')) - parseFloat(a.getAttribute('data-rating'));
            } else if (sortBy === 'fee') {
                return parseFloat(a.getAttribute('data-fee')) - parseFloat(b.getAttribute('data-fee'));
            }
        });
        
        // Remove all visible cards first
        cardsArray.forEach(card => {
            card.remove();
        });
        
        // Append sorted cards
        cardsArray.forEach(card => {
            attractionsContainer.appendChild(card);
        });
    }
});
</script>
@endsection