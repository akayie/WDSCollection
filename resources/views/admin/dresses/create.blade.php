@extends('layouts.admin')
@section('content')

    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="mt-4">Create New Dress</h1>
            <a href="{{route('backend.dresses.index')}}" class="btn btn-outline-danger shadow-sm mt-4">
                <i class="fas fa-times me-1"></i> Cancel
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{route('backend.dresses.index')}}">Dresses</a></li>
            <li class="breadcrumb-item active">Dress Create</li>
        </ol>

        <div class="card mb-5 shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <i class="fas fa-plus-circle me-1"></i>
                <strong>Add Dress Details</strong>
            </div>
            <div class="card-body p-4">
                <form action="{{route('backend.dresses.store')}}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label fw-bold">Dress Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control shadow-sm @error('name') is-invalid @enderror" value="{{old('name')}}" id="name" name="name" placeholder="Enter dress name">
                            @error('name')
                                <div class="invalid-feedback">{{ $message}} </div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select shadow-sm @error('category_id') is-invalid @enderror">
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message}} </div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
    <div class="col-md-6 mb-3">
        <label for="rental_price" class="form-label fw-bold">Rental Price (MMK) <span class="text-danger">*</span></label>
        <input type="number" min="0"
               class="form-control shadow-sm @error('rental_price') is-invalid @enderror"
               value="{{ old('rental_price') }}"
               id="rental_price" name="rental_price" placeholder="0">
        @error('rental_price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="discount" class="form-label fw-bold">Discount Amount (MMK)</label>
        <input type="number" min="0"
               class="form-control shadow-sm @error('discount') is-invalid @enderror"
               value="{{ old('discount', 0) }}"
               id="discount" name="discount">
        <div class="form-text">
            Net Price: <span id="final_price_preview" class="text-success fw-bold">0</span> MMK
        </div>
    </div>
</div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="size" class="form-label fw-bold">Size</label>
                            <select name="size" class="form-select shadow-sm @error('size') is-invalid @enderror">
                                <option value="S" {{ old('size') == 'S' ? 'selected' : '' }}>Small (S)</option>
                                <option value="M" {{ old('size') == 'M' ? 'selected' : '' }}>Medium (M)</option>
                                <option value="L" {{ old('size') == 'L' ? 'selected' : '' }}>Large (L)</option>
                                <option value="XL" {{ old('size') == 'XL' ? 'selected' : '' }}>Extra Large (XL)</option>
                            </select>
                            @error('size')
                                <div class="invalid-feedback">{{ $message}} </div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="color" class="form-label fw-bold">Color</label>
                            <input type="text" class="form-control shadow-sm @error('color') is-invalid @enderror" value="{{old('color')}}" id="color" name="color" placeholder="e.g. White">
                            @error('color')
                                <div class="invalid-feedback">{{ $message}} </div>
                            @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="gender" class="form-label fw-bold">Gender</label>
                            <select name="gender" class="form-select shadow-sm @error('gender') is-invalid @enderror">
                                <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                <option value="unisex" {{ old('gender') == 'unisex' ? 'selected' : '' }}>Unisex</option>
                            </select>
                            @error('gender')
                                <div class="invalid-feedback">{{ $message}} </div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label for="quantity" class="form-label fw-bold">Initial Stock Quantity</label>
                            <input type="number" class="form-control shadow-sm @error('quantity') is-invalid @enderror" value="{{old('quantity', 1)}}" id="quantity" name="quantity">
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message}} </div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Description</label>
                        <textarea name="description" class="form-control shadow-sm" rows="4" placeholder="Describe the material, style, and brand details...">{{ old('description') }}</textarea>
                    </div>

                    <hr class="my-4">
                    <h5 class="mb-4 text-primary"><i class="fas fa-images me-2"></i>Dress Media Gallery</h5>

                    <div class="row">
                        {{-- Main Image --}}
                        <div class="col-md-4 mb-4">
                            <div class="border rounded p-3 bg-light text-center">
                                <label for="image" class="form-label fw-bold d-block">Main Dress Photo *</label>
                                <div class="mb-2">
                                    <img id="preview_main" src="https://placehold.co/150x150?text=No+Image" class="rounded shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                                </div>
                                <input type="file" class="form-control form-control-sm img-input @error('image') is-invalid @enderror" accept="image/*" id="image" name="image" data-preview="preview_main">
                                @error('image')
                                    <div class="invalid-feedback text-start">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Detail Image 1 --}}
                        <div class="col-md-4 mb-4">
                            <div class="border rounded p-3 bg-light text-center">
                                <label for="detail_image1" class="form-label fw-bold d-block">Detail Photo 1</label>
                                <div class="mb-2">
                                    <img id="preview_d1" src="https://placehold.co/150x150?text=No+Image" class="rounded shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                                </div>
                                <input type="file" class="form-control form-control-sm img-input @error('detail_image1') is-invalid @enderror" accept="image/*" id="detail_image1" name="detail_image1" data-preview="preview_d1">
                                @error('detail_image1')
                                    <div class="invalid-feedback text-start">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Detail Image 2 --}}
                        <div class="col-md-4 mb-4">
                            <div class="border rounded p-3 bg-light text-center">
                                <label for="detail_image2" class="form-label fw-bold d-block">Detail Photo 2</label>
                                <div class="mb-2">
                                    <img id="preview_d2" src="https://placehold.co/150x150?text=No+Image" class="rounded shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                                </div>
                                <input type="file" class="form-control form-control-sm img-input @error('detail_image2') is-invalid @enderror" accept="image/*" id="detail_image2" name="detail_image2" data-preview="preview_d2">
                                @error('detail_image2')
                                    <div class="invalid-feedback text-start">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button class="btn btn-primary btn-lg shadow" type="submit">
                            <i class="fas fa-save me-1"></i> Save Dress Entry
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('script')
@section('script')
<script>
    $(document).ready(function() {
        // Run once on load to handle old() values from validation errors
        updateFinalPrice();

        // Image Preview Logic
        $('.img-input').change(function() {
            const file = this.files[0];
            const previewId = $(this).data('preview');
            const placeholder = "https://placehold.co/150x150?text=No+Image";

            if (file) {
                let reader = new FileReader();
                reader.onload = function(event) {
                    $('#' + previewId).attr('src', event.target.result);
                }
                reader.readAsDataURL(file);
            } else {
                // Reset to placeholder if file is cleared
                $('#' + previewId).attr('src', placeholder);
            }
        });

        // Live Price Calculation
        function updateFinalPrice() {
            let price = parseFloat($('#rental_price').val()) || 0;
            let discount = parseFloat($('#discount').val()) || 0;
            // Ensure net price doesn't show as negative
            let final = Math.max(0, price - discount);
            $('#final_price_preview').text(final.toLocaleString());
        }

        $('#rental_price, #discount').on('input', updateFinalPrice);
    });
</script>
@endsection
