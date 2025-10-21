@extends('Backend.master')

@section('title', 'Edit Breadcrumb')

@section('breadcrumb', 'Breadcrumbs > Edit')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Edit Breadcrumb</h3>
                    <div class="card-tools">
                        <a href="{{ route('breadcrumbs.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Breadcrumbs
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('breadcrumbs.update', $breadcrumb) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="page_name" class="form-label">Page Name</label>
                                    <select class="form-control @error('page_name') is-invalid @enderror" id="page_name" name="page_name" required>
                                        <option value="">Select Page Name</option>
                                        @foreach($pageNames as $page)
                                            <option value="{{ $page }}" {{ old('page_name', $breadcrumb->page_name) == $page ? 'selected' : '' }}>{{ $page }}</option>
                                        @endforeach
                                    </select>
                                    @error('page_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="1" {{ old('status', $breadcrumb->status) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $breadcrumb->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                            @if($breadcrumb->image)
                                <img src="{{ asset($breadcrumb->image) }}" alt="Current Image" width="100" class="mt-2">
                            @endif
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Breadcrumb
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
