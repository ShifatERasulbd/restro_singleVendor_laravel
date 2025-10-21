@extends('Backend.master')

@section('title', 'Edit Offer Banner')

@section('breadcrumb', 'Offer Banners > Edit')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Edit Offer Banner</h3>
                    <div class="card-tools">
                        <a href="{{ route('offer-banners.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back to Offer Banners
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('offer-banners.update', $offerBanner) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="link" class="form-label">Link</label>
                                    <input type="url" class="form-control @error('link') is-invalid @enderror" id="link" name="link" value="{{ old('link', $offerBanner->link) }}" required>
                                    @error('link')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="1" {{ old('status', $offerBanner->status) == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status', $offerBanner->status) == '0' ? 'selected' : '' }}>Inactive</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="image" class="form-label">Image</label>
                            @if($offerBanner->image)
                                <div class="mb-2">
                                    <img src="{{ asset($offerBanner->image) }}" alt="Current Image" width="200">
                                    <p class="text-muted">Current image. Upload a new one to replace.</p>
                                </div>
                            @endif
                            <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Offer Banner
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
