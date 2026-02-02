@extends('layouts.app')

@section('title', $author->full_name)

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <!-- Header with Breadcrumb -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('authors.index') }}">Authors</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $author->full_name }}</li>
                        </ol>
                    </nav>
                    <h1 class="h2 mb-0">
                        <i class="bi bi-person-badge me-2"></i>{{ $author->full_name }}
                    </h1>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('authors.edit', $author) }}" class="btn btn-outline-primary">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <form action="{{ route('authors.destroy', $author) }}" method="POST" 
                          class="d-inline" 
                          onsubmit="return confirmDelete()">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>

            <div class="row">
                <!-- Author Information Card -->
                <div class="col-lg-4 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-info-circle me-2"></i>Author Information
                            </h5>
                        </div>
                        <div class="card-body">
                            <!-- Author Avatar -->
                            <div class="mb-4">
                                <div class="d-flex align-items-center mb-3">
                                    <div class="avatar-circle bg-primary text-white me-3">
                                        <span>{{ substr($author->first_name, 0, 1) }}{{ substr($author->last_name, 0, 1) }}</span>
                                    </div>
                                    <div>
                                        <h3 class="h4 mb-0">{{ $author->full_name }}</h3>
                                        <small class="text-muted">Author</small>
                                    </div>
                                </div>
                                <div class="progress mt-2" style="height: 8px;">
                                    <div class="progress-bar bg-success" role="progressbar" 
                                         style="width: {{ min(($author->books_count / 10) * 100, 100) }}%" 
                                         aria-valuenow="{{ $author->books_count }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="10">
                                    </div>
                                </div>
                                <small class="text-muted">{{ $author->books_count }} books published</small>
                            </div>

                            <!-- Author Details -->
                            <div class="author-details">
                                <div class="detail-item mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-envelope me-2 text-primary"></i>
                                        <div>
                                            <small class="text-muted d-block">Email Address</small>
                                            <a href="mailto:{{ $author->email }}" class="text-decoration-none">
                                                <strong>{{ $author->email }}</strong>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <div class="detail-item mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-telephone me-2 text-primary"></i>
                                        <div>
                                            <small class="text-muted d-block">Phone Number</small>
                                            <strong>
                                                @if($author->phone)
                                                    <a href="tel:{{ $author->phone }}" class="text-decoration-none">{{ $author->phone }}</a>
                                                @else
                                                    <span class="text-muted">Not provided</span>
                                                @endif
                                            </strong>
                                        </div>
                                    </div>
                                </div>

                                <div class="detail-item">
                                    <div class="d-flex align-items-start">
                                        <i class="bi bi-calendar3 me-2 text-primary mt-1"></i>
                                        <div>
                                            <small class="text-muted d-block">Member Since</small>
                                            <strong>{{ $author->created_at->format('M d, Y') }}</strong>
                                            <small class="d-block text-muted">{{ $author->created_at->diffForHumans() }}</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Biography & Books Section -->
                <div class="col-lg-8">
                    <!-- Biography Card -->
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">
                                <i class="bi bi-card-text me-2"></i>Biography
                            </h5>
                            @if(!$author->biography)
                                <a href="{{ route('authors.edit', $author) }}" class="btn btn-light btn-sm">
                                    <i class="bi bi-plus-circle me-1"></i>Add Biography
                                </a>
                            @endif
                        </div>
                        <div class="card-body">
                            @if($author->biography)
                                <div class="biography-content p-3 bg-light rounded">
                                    <p style="white-space: pre-line; line-height: 1.8;">{{ $author->biography }}</p>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="bi bi-journal-text fs-1 text-muted mb-3"></i>
                                    <h5 class="text-muted">No Biography Yet</h5>
                                    <p class="text-muted mb-4">Add a biography to tell readers about this author</p>
                                    <a href="{{ route('authors.edit', $author) }}" class="btn btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i>Add Biography
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Books Card -->
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-success text-white">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">
                                    <i class="bi bi-book me-2"></i>Published Books
                                    <span class="badge bg-light text-dark ms-2">{{ $author->books_count }}</span>
                                </h5>
                                <div>
                                    <a href="{{ route('books.create', ['author_id' => $author->id]) }}" class="btn btn-light btn-sm me-2">
                                        <i class="bi bi-plus-circle me-1"></i>Add Book
                                    </a>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($author->books_count > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Year</th>
                                                <th>ISBN</th>
                                                <th>Genre</th>
                                                <th>Price</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($author->books as $book)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="book-cover me-2">
                                                                <i class="bi bi-book text-primary fs-5"></i>
                                                            </div>
                                                            <div>
                                                                <strong class="d-block">{{ $book->title }}</strong>
                                                                @if($book->description)
                                                                    <small class="text-muted text-truncate d-block" style="max-width: 200px;">
                                                                        {{ Str::limit($book->description, 50) }}
                                                                    </small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info">{{ $book->publication_year }}</span>
                                                    </td>
                                                    <td>
                                                        <code class="small bg-light p-1 rounded">{{ $book->isbn }}</code>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-light text-dark border">{{ $book->genre }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold text-success">₹{{ number_format($book->price, 2) }}</span>
                                                    </td>
                                                    
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="bi bi-book fs-1 text-muted mb-3"></i>
                                    <h5 class="text-muted">No Books Published</h5>
                                    <p class="text-muted mb-4">This author hasn't published any books yet.</p>
                                    <a href="{{ route('books.create', ['author_id' => $author->id]) }}" class="btn btn-primary">
                                        <i class="bi bi-plus-circle me-1"></i>Add First Book
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>Confirm Delete
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4">
                <p class="mb-0">Are you sure you want to delete <strong>{{ $author->full_name }}</strong>?</p>
                @if($author->books_count > 0)
                    <div class="alert alert-warning mt-3">
                        <i class="bi bi-exclamation-circle me-2"></i>
                        This will also delete <strong>{{ $author->books_count }} book(s)</strong> by this author.
                    </div>
                @endif
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <form id="deleteAuthorForm" action="{{ route('authors.destroy', $author) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete Author</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .avatar-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 1.25rem;
    }
    
    .breadcrumb {
        background: transparent;
        padding-left: 0;
    }
    
    .breadcrumb-item a {
        text-decoration: none;
        color: #6c757d;
        transition: color 0.2s;
    }
    
    .breadcrumb-item a:hover {
        color: #0d6efd;
    }
    
    .breadcrumb-item.active {
        color: #0d6efd;
        font-weight: 500;
    }
    
    .card {
        border-radius: 10px;
        border: 1px solid #e9ecef;
    }
    
    .card-header {
        border-radius: 10px 10px 0 0 !important;
        padding: 1rem 1.5rem;
    }
    
    .author-details {
        border-top: 1px solid #e9ecef;
        padding-top: 1.5rem;
    }
    
    .detail-item {
        padding-bottom: 1rem;
        border-bottom: 1px solid #f8f9fa;
    }
    
    .detail-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    
    .biography-content {
        background: #f8f9fa;
        padding: 1.5rem;
        border-radius: 8px;
        line-height: 1.8;
    }
    
    .table thead th {
        border-bottom: 2px solid #dee2e6;
        border-top: none;
        font-weight: 600;
        color: #495057;
        padding: 1rem;
        background: #f8f9fa;
    }
    
    .table tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.05);
    }
    
    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
    }
    
    .book-cover {
        width: 36px;
        height: 36px;
        background: rgba(13, 110, 253, 0.1);
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .badge {
        font-size: 0.8em;
        font-weight: 500;
        padding: 0.35em 0.65em;
    }
    
    .progress {
        border-radius: 4px;
    }
    
    .dropdown-menu {
        min-width: 160px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border: 1px solid #e9ecef;
    }
    
    .dropdown-item {
        padding: 0.5rem 1rem;
        display: flex;
        align-items: center;
    }
    
    .text-truncate {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    @media (max-width: 768px) {
        .d-flex.justify-content-between {
            flex-direction: column;
            gap: 1rem;
        }
        
        .d-flex.gap-2 {
            width: 100%;
            justify-content: flex-start;
        }
        
        .card-header .d-flex {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function confirmDelete() {
        event.preventDefault();
        const modal = new bootstrap.Modal(document.getElementById('deleteModal'));
        modal.show();
        return false;
    }
    
    function exportBooks() {
        // Export functionality
        alert('Export feature coming soon!');
    }
    
    // Auto-dismiss alerts
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-dismiss alerts after 5 seconds
        const alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
        alerts.forEach(alert => {
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
        
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    });
</script>
@endpush