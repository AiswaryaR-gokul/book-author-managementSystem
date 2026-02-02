@extends('layouts.app')

@section('title', 'Authors Management')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Authors List</h3>
                    <div class="card-tools">
                        <a href="{{ route('authors.create') }}" class="btn btn-success btn-sm">
                            <i class="fas fa-plus"></i> Add New Author
                        </a>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <form action="{{ route('authors.index') }}" method="GET" class="form-inline">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Search authors..." value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        @if(request('search'))
                                            <a href="{{ route('authors.index') }}" class="btn btn-outline-danger" title="Clear search">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                    
                    @if(request('search'))
                        <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
                            Showing results for: <strong>"{{ request('search') }}"</strong>
                            <a href="{{ route('authors.index') }}" class="close">
                                <span aria-hidden="true">&times;</span>
                            </a>
                        </div>
                    @endif
                    
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Books</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($authors as $author)
                            <tr>
                                <td>{{ $author->id }}</td>
                                <td>{{ $author->full_name }}</td>
                                <td>{{ $author->email }}</td>
                                <td>{{ $author->phone ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $author->books_count }}</span>
                                </td>
                                <td>
                                    <div class="dropdown">
                                        <button class="btn btn-secondary btn-sm dropdown-toggle" type="button" 
                                                data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                            <i class="fas fa-cog"></i> Actions
                                        </button>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            <a class="dropdown-item bg-info" href="{{ route('authors.show', $author) }}">
                                                <i class="fas fa-eye text-white mr-2"></i> View Details
                                            </a>
                                            <a class="dropdown-item bg-warning" href="{{ route('authors.edit', $author) }}">
                                                <i class="fas fa-edit text-dark mr-2"></i> Edit Author
                                            </a>
                                            <a class="dropdown-item bg-success" href="{{ route('books.create', ['author_id' => $author->id]) }}">
                                                <i class="fas fa-plus-circle text-white mr-2"></i> Add Book
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <form action="{{ route('authors.destroy', $author) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item bg-danger" 
                                                        onclick="return confirm('Are you sure you want to delete this author?')">
                                                    <i class="fas fa-trash mr-2"></i> Delete Author
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center">
                                    @if(request('search'))
                                        No authors found matching "{{ request('search') }}".
                                        <a href="{{ route('authors.index') }}" class="btn btn-sm btn-link">Show all authors</a>
                                    @else
                                        No authors found.
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <!-- /.card-body -->
                <div class="card-footer clearfix">
                    {{ $authors->appends(['search' => request('search')])->links() }}
                </div>
            </div>
            <!-- /.card -->
        </div>
         <div class="footer">
        Developed by <b>Aiswarya R</b> |
        <a href="https://github.com/AiswaryaR-gokul" target="_blank">
            GitHub
        </a>
    </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .dropdown-menu {
        min-width: 160px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        border: 1px solid #e3e6f0;
    }
    
    .dropdown-item {
        padding: 0.375rem 1rem;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
    }
    
    .dropdown-item:hover {
        background-color: #f8f9fc;
    }
    
    .dropdown-item.text-danger:hover {
        background-color: #f8d7da;
        color: #721c24 !important;
    }
    
    .dropdown-toggle::after {
        margin-left: 0.5em;
        vertical-align: middle;
    }
    
    .btn-sm.dropdown-toggle {
        padding: 0.25rem 0.75rem;
        font-size: 0.875rem;
    }
    
    .dropdown-divider {
        margin: 0.25rem 0;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .input-group .btn-outline-danger {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
        border-left: 0;
    }
    
    .alert-dismissible .close {
        position: absolute;
        top: 0;
        right: 0;
        padding: 0.75rem 1.25rem;
        color: inherit;
    }
</style>
@endpush

@push('scripts')
<script>
    // Initialize dropdowns
    $(document).ready(function() {
        // Enable Bootstrap dropdowns
        $('.dropdown-toggle').dropdown();
        
        // Prevent form submission when clicking inside dropdown (except delete)
        $('.dropdown-menu form').click(function(e) {
            e.stopPropagation();
        });
        
        // Clear search functionality
        $('.btn-outline-danger').click(function(e) {
            e.preventDefault();
            window.location.href = "{{ route('authors.index') }}";
        });
        
        // Auto-focus search input
        @if(request('search'))
            $('input[name="search"]').focus();
        @endif
    });
</script>
@endpush