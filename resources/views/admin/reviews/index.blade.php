@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <a href="/admin/dashboard" class="btn btn-outline-secondary btn-sm me-2">
                <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
            </a>
            <h1 class="h2 fw-bold text-warning">
                <i class="fas fa-comments me-2"></i>Manage Reviews
            </h1>
            <div>
                <a href="{{ route('admin.reviews.create') }}" class="btn btn-warning btn-lg">
                    <i class="fas fa-plus-circle me-2"></i>Add New Review
                </a>
            </div>
        </div>

        <div class="card border-0 shadow-lg">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Type</th>
                                <th>Item</th>
                                <th>Reviewer</th>
                                <th>Rating</th>
                                <th>Review</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($reviews as $review)
                                <tr>
                                    <td>
                                        @if($review->reviewable_type === 'App\Models\Accommodation')
                                            <span class="badge bg-primary">Accommodation</span>
                                        @elseif($review->reviewable_type === 'App\Models\Province')
                                            <span class="badge bg-success">Province</span>
                                        @elseif($review->reviewable_type === 'App\Models\Attraction')
                                            <span class="badge bg-info">Attraction</span>
                                        @else
                                            <span class="badge bg-secondary">Other</span>
                                        @endif
                                    </td>
                                    <td class="fw-bold">
                                        @if($review->reviewable)
                                            {{ $review->reviewable->name }}
                                        @else
                                            <span class="text-danger">Item Deleted</span>
                                        @endif
                                    </td>
                                    <td>{{ $review->user_name }}</td>
                                    <td>
                                        <span class="badge bg-success">
                                            <i class="fas fa-star me-1"></i>{{ $review->rating }}
                                        </span>
                                    </td>
                                    <td class="text-truncate" style="max-width: 300px">{{ $review->content }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('admin.reviews.edit', $review) }}"
                                            class="btn btn-sm btn-warning me-2">
                                            <i class="fas fa-edit me-1"></i>Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                                            class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete this review?')">
                                                <i class="fas fa-trash me-1"></i>Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection