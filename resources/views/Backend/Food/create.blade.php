    @extends('Backend.master')

    @section('title', 'Add New Food')

    @section('breadcrumb', 'Foods > Add New')

    @section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Add New Food</h3>
                        <div class="card-tools">
                            <a href="{{ route('foods.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back to Foods
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('foods.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="category" class="form-label">Category</label>
                                        <select class="form-control @error('category') is-invalid @enderror" id="category" name="category" required>
                                            <option value="">Select Category</option>
                                            @foreach($menuCategories as $cat)
                                                <option value="{{ $cat->id }}" {{ old('category') == $cat->name ? 'selected' : '' }}>{{ $cat->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('category')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="price" class="form-label">Price</label>
                                        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" id="price" name="price" value="{{ old('price') }}" required>
                                        @error('price')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="offerPrice" class="form-label">Offer Price</label>
                                        <input type="number" step="0.01" class="form-control @error('offerPrice') is-invalid @enderror" id="offerPrice" name="offerPrice" value="{{ old('offerPrice') }}">
                                        @error('offerPrice')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="stock" class="form-label">Stock</label>
                                        <input type="number" class="form-control @error('stock') is-invalid @enderror" id="stock" name="stock" value="{{ old('stock', 0) }}" min="0" required>
                                        @error('stock')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Image</label>
                                <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/*" required>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                            <option value="1" {{ old('status', '1') == '1' ? 'selected' : '' }}>Active</option>
                                            <option value="0" {{ old('status', '0') == '0' ? 'selected' : '' }}>Inactive</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="is_featured" class="form-label">Is Featured</label>
                                        <select class="form-control @error('is_featured') is-invalid @enderror" id="is_featured" name="is_featured" required>
                                            <option value="1" {{ old('is_featured', '0') == '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="0" {{ old('is_featured', '0') == '0' ? 'selected' : '' }}>No</option>
                                        </select>
                                        @error('is_featured')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="is_available" class="form-label">Is Available</label>
                                        <select class="form-control @error('is_available') is-invalid @enderror" id="is_available" name="is_available" required>
                                            <option value="1" {{ old('is_available', '1') == '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="0" {{ old('is_available', '0') == '0' ? 'selected' : '' }}>No</option>
                                        </select>
                                        @error('is_available')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label for="is_popular" class="form-label">Is Popular</label>
                                        <select class="form-control @error('is_popular') is-invalid @enderror" id="is_popular" name="is_popular" required>
                                            <option value="1" {{ old('is_popular', '0') == '1' ? 'selected' : '' }}>Yes</option>
                                            <option value="0" {{ old('is_popular', '0') == '0' ? 'selected' : '' }}>No</option>
                                        </select>
                                        @error('is_popular')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Customize Options</label>
                                    <div id="customize-container">
                                        <div class="row mb-2 customize-row">
                                            <div class="col-md-5">
                                                <input type="text" class="form-control" name="customize_names[]" placeholder="Option Name" required>
                                            </div>
                                            <div class="col-md-5">
                                                <input type="number" step="0.01" min="0" class="form-control" name="customize_prices[]" placeholder="Price" required>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-danger remove-customize">Remove</button>
                                            </div>
                                        </div>
                                        <div class="row mb-2 customize-row">
                                            <div class="col-md-5">
                                                <input type="text" class="form-control" name="customize_names[]" placeholder="Option Name" required>
                                            </div>
                                            <div class="col-md-5">
                                                <input type="number" step="0.01" min="0" class="form-control" name="customize_prices[]" placeholder="Price" required>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="button" class="btn btn-danger remove-customize">Remove</button>
                                            </div>
                                        </div>
                                    </div>
                                    <button type="button" class="btn btn-secondary" id="add-customize">Add Customize Option</button>
                                    @error('customize_names')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                    @error('customize_prices')
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="ingredients" class="form-label">Ingredients</label>
                                        <div id="ingredients-container">
                                            <div class="input-group mb-2">
                                                <input type="text" class="form-control" name="ingredients[]" placeholder="Ingredient" required>
                                                <button type="button" class="btn btn-danger remove-ingredient">Remove</button>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-secondary" id="add-ingredient">Add Ingredient</button>
                                        @error('ingredients')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Save Food
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        $('#add-customize').click(function() {
            $('#customize-container').append('<div class="row mb-2 customize-row"><div class="col-md-5"><input type="text" class="form-control" name="customize_names[]" placeholder="Option Name" required></div><div class="col-md-5"><input type="number" step="0.01" min="0" class="form-control" name="customize_prices[]" placeholder="Price" required></div><div class="col-md-2"><button type="button" class="btn btn-danger remove-customize">Remove</button></div></div>');
        });

        $(document).on('click', '.remove-customize', function() {
            $(this).closest('.customize-row').remove();
        });

        $('#add-ingredient').click(function() {
            $('#ingredients-container').append('<div class="input-group mb-2"><input type="text" class="form-control" name="ingredients[]" placeholder="Ingredient" required><button type="button" class="btn btn-danger remove-ingredient">Remove</button></div>');
        });

        $(document).on('click', '.remove-ingredient', function() {
            $(this).closest('.input-group').remove();
        });
    });
    </script>
    @endsection
