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
                <i class="fas fa-map-marked-alt me-2"></i>Cambodia's Provinces
            </h1>
            <p class="text-muted mt-2 date">{{ date('F j, Y') }}</p>
        </div>
        <div class="col-auto">
            <a href="{{ route('admin.provinces.create') }}" 
               class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">
                <i class="fas fa-plus-circle me-2"></i>Add Province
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
                        <input type="text" id="provinceSearch" class="form-control border-start-0" 
                               placeholder="Search provinces...">
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <div class="d-flex justify-content-md-end gap-2">
                        <select class="form-select w-auto" id="sortProvinces">
                            <option value="name">Sort by Name</option>
                            <option value="population">Sort by Population</option>
                            <option value="rating">Sort by Rating</option>
                        </select>
                        
                        <!-- Fixed Filter Dropdown - Simple Select Instead of Dropdown -->
                        <select class="form-select w-auto" id="filterProvinces">
                            <option value="">All Provinces</option>
                            <option value="highpop">High Population</option>
                            <option value="toprated">Top Rated</option>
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
                            <i class="fas fa-map-marker-alt text-primary fa-2x"></i>
                        </div>
                        <div>
                            <h3 class="h2 mb-0 fw-bold">{{ count($provinces) }}</h3>
                            <p class="mb-0">Total Provinces</p>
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
                            <i class="fas fa-users text-success fa-2x"></i>
                        </div>
                        <div>
                            <h3 class="h2 mb-0 fw-bold">{{ number_format($provinces->sum('population')) }}</h3>
                            <p class="mb-0">Total Population</p>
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
                            <h3 class="h2 mb-0 fw-bold">{{ number_format($provinces->avg('visitor_rating'), 1) }}</h3>
                            <p class="mb-0">Avg. Rating</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Provinces Grid -->
    <div class="row g-4" id="provincesContainer">
        @foreach($provinces as $province)
        <div class="col-12 col-md-6 col-lg-4 province-card" 
             data-name="{{ strtolower($province->name) }}"
             data-population="{{ $province->population }}"
             data-rating="{{ $province->visitor_rating }}">
            <div class="card h-100 border-0 shadow hover-shadow transition-300 rounded-4 overflow-hidden">
                <div class="position-relative province-image-container">
                    <img src="{{ asset('storage/' . $province->image_path) }}" 
                         class="province-image card-img-top" 
                         alt="{{ $province->name }}"
                         style="height: 220px; object-fit: cover;">
                    
                    <div class="position-absolute top-0 end-0 m-3">
                        <div class="badge bg-light text-dark p-2 rounded-pill shadow">
                            <i class="fas fa-star text-warning me-1"></i>
                            <strong>{{ $province->visitor_rating }}</strong>/5
                        </div>
                    </div>
                    
                    <div class="position-absolute bottom-0 start-0 w-100 province-gradient p-3">
                        <h2 class="h4 fw-bold text-white mb-0">{{ $province->name }}</h2>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Stats Row -->
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-3 text-center h-100">
                                <div class="text-primary"><i class="fas fa-users fa-lg"></i></div>
                                <h5 class="mt-2 mb-0 fw-bold">{{ number_format($province->population) }}</h5>
                                <div class="small text-muted">Population</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="bg-light rounded-3 p-3 text-center h-100">
                                <div class="text-info"><i class="fas fa-language fa-lg"></i></div>
                                <h5 class="mt-2 mb-0 fw-bold text-truncate" title="{{ $province->local_language }}">{{ $province->local_language }}</h5>
                                <div class="small text-muted">Language</div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Highlights -->
                    <div class="mb-3">
                        <h3 class="d-flex align-items-center">
                            <span class="badge bg-primary rounded-pill me-2">
                                <i class="fas fa-bolt"></i>
                            </span>
                            <span class="h6 fw-bold mb-0">Key Highlights</span>
                        </h3>
                        <p class="text-muted mb-0 ps-4">{{ Str::limit($province->highlights, 80) }}</p>
                    </div>
                    
                    <!-- Climate & Weather -->
                    <div class="mb-3">
                        <h3 class="d-flex align-items-center">
                            <span class="badge bg-success rounded-pill me-2">
                                <i class="fas fa-cloud-sun"></i>
                            </span>
                            <span class="h6 fw-bold mb-0">Climate & Weather</span>
                        </h3>
                        <div class="ps-4 text-muted small">
                            <div class="mb-1"><strong>Impact:</strong> {{ Str::limit($province->climate_change_impact, 40) }}</div>
                            <div><strong>Weather:</strong> {{ Str::limit($province->weather, 40) }}</div>
                        </div>
                    </div>
                    
                    <!-- Cuisine -->
                    <div>
                        <h3 class="d-flex align-items-center">
                            <span class="badge bg-warning text-dark rounded-pill me-2">
                                <i class="fas fa-utensils"></i>
                            </span>
                            <span class="h6 fw-bold mb-0">Local Cuisine</span>
                        </h3>
                        <p class="text-muted mb-0 ps-4">{{ Str::limit($province->local_cuisine, 80) }}</p>
                    </div>
                </div>

                <div class="card-footer bg-white border-0 p-3">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.provinces.edit', $province) }}" 
                           class="btn btn-outline-primary flex-grow-1">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        
  <form method="POST" action="{{ route('admin.provinces.destroy', $province) }}">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" 
                                onclick="return confirm('Delete this province?')">
                            <i class="fas fa-trash me-1"></i>Delete
                        </button>
                    </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Delete Modal -->
        <div class="modal fade" id="deleteModal{{ $province->id }}" tabindex="-1" aria-hidden="true">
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
                            <h4>Delete {{ $province->name }} Province?</h4>
                            <p class="text-muted">This action cannot be undone and all associated data will be permanently removed.</p>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form method="POST" action="{{ route('admin.provinces.destroy', $province) }}">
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
            <h3 class="text-muted">No provinces found</h3>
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

.province-gradient {
    background: linear-gradient(0deg, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 100%);
}

.province-image-container {
    overflow: hidden;
}

.province-image {
    transition: transform 0.5s ease;
}

.hover-shadow:hover .province-image {
    transform: scale(1.05);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('provinceSearch');
    const sortSelect = document.getElementById('sortProvinces');
    const filterSelect = document.getElementById('filterProvinces');
    const clearFiltersBtn = document.getElementById('clearFilters');
    const provincesContainer = document.getElementById('provincesContainer');
    const noResults = document.getElementById('noResults');
    const provinceCards = document.querySelectorAll('.province-card');
    
    // Search functionality
    searchInput.addEventListener('keyup', applyFilters);
    
    // Sorting functionality
    sortSelect.addEventListener('change', applyFilters);
    
    // Filter functionality (fixed)
    filterSelect.addEventListener('change', applyFilters);
    
    // Clear filters button
    clearFiltersBtn.addEventListener('click', clearFilters);
    
    function clearFilters() {
        searchInput.value = '';
        sortSelect.value = 'name';
        filterSelect.value = '';
        applyFilters();
    }
    
    function applyFilters() {
        const searchValue = searchInput.value.toLowerCase();
        const filterValue = filterSelect.value;
        let visibleCount = 0;
        
        // Apply filters
        provinceCards.forEach(card => {
            const provinceName = card.getAttribute('data-name');
            const provincePopulation = parseInt(card.getAttribute('data-population'));
            const provinceRating = parseFloat(card.getAttribute('data-rating'));
            
            // Check if matches search
            const matchesSearch = provinceName.includes(searchValue);
            
            // Check if matches filter
            let matchesFilter = true;
            if (filterValue === 'highpop') {
                matchesFilter = provincePopulation > 500000; // Example threshold
            } else if (filterValue === 'toprated') {
                matchesFilter = provinceRating >= 4.0; // Example threshold
            }
            
            // Show or hide based on combined criteria
            if (matchesSearch && matchesFilter) {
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
        const cardsArray = Array.from(provinceCards).filter(card => !card.classList.contains('d-none'));
        
        cardsArray.sort((a, b) => {
            if (sortBy === 'name') {
                return a.getAttribute('data-name').localeCompare(b.getAttribute('data-name'));
            } else if (sortBy === 'population') {
                return parseInt(b.getAttribute('data-population')) - parseInt(a.getAttribute('data-population'));
            } else if (sortBy === 'rating') {
                return parseFloat(b.getAttribute('data-rating')) - parseFloat(a.getAttribute('data-rating'));
            }
        });
        
        // Remove all visible cards first
        cardsArray.forEach(card => {
            card.remove();
        });
        
        // Append sorted cards
        cardsArray.forEach(card => {
            provincesContainer.appendChild(card);
        });
    }
});
</script>
@endsection