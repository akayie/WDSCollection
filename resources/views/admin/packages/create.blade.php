@extends('layouts.admin')
@section('content')

    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="mt-4">Create New Package</h1>
            <a href="{{route('backend.packages.index')}}" class="btn btn-outline-danger shadow-sm mt-4">
                <i class="fas fa-times me-1"></i> Cancel
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{route('backend.packages.index')}}">Packages</a></li>
            <li class="breadcrumb-item active">Package Create</li>
        </ol>

        <div class="card mb-5 shadow-sm border-0">
            <div class="card-header bg-primary text-white py-3">
                <i class="fas fa-plus-circle me-1"></i>
                <strong>Add Wedding Package Details</strong>
            </div>
            <div class="card-body p-4">
                <form action="{{route('backend.packages.store')}}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label for="category_id" class="form-label fw-bold">Collection Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select shadow-sm @error('category_id') is-invalid @enderror">
                                <option value="">-- Select Category --</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label fw-bold">Package Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" value="{{old('name')}}" id="name" name="name" placeholder="e.g. Royal Myanmar Wedding">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="qty" class="form-label fw-bold">Available Slots/Qty</label>
                            <input type="number" class="form-control @error('qty') is-invalid @enderror" value="{{old('qty', 1)}}" id="qty" name="qty">
                            @error('qty')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label fw-bold">Original Price (MMK) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('price') is-invalid @enderror" value="{{old('price')}}" id="price" name="price" placeholder="0">
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="discount" class="form-label fw-bold">Discount Amount (MMK)</label>
                            <input type="number" class="form-control @error('discount') is-invalid @enderror" value="{{old('discount', 0)}}" id="discount" name="discount">
                            <div class="form-text">Final Price: <span id="final_price_preview" class="text-success fw-bold">0</span> MMK</div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Inclusions & Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="5" placeholder="List the details included in this package...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <hr class="my-4">
                    <h5 class="mb-4 text-primary"><i class="fas fa-images me-2"></i>Media Gallery (Max 5 Images)</h5>

                    <div class="row">
                        @for($i = 1; $i <= 5; $i++)
                        <div class="col-md-4 mb-4">
                            <div class="border rounded p-3 bg-light text-center">
                                <label for="image{{$i}}" class="form-label fw-bold d-block">
                                    {{ $i == 1 ? 'Main Photo *' : 'Gallery Photo ' . ($i - 1) }}
                                </label>

                                {{-- Preview Box --}}
                                <div class="mb-2">
                                    <img id="preview{{$i}}" src="https://placehold.co/150x150?text=No+Image"
                                         class="rounded shadow-sm" style="width: 120px; height: 120px; object-fit: cover;">
                                </div>

                                <input type="file" class="form-control form-control-sm img-input @error('image'.$i) is-invalid @enderror"
                                       accept="image/*" id="image{{$i}}" name="image{{$i}}" data-preview="preview{{$i}}">
                                @error('image'.$i)
                                    <div class="invalid-feedback text-start">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        @endfor
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button class="btn btn-primary btn-lg shadow" type="submit">
                            <i class="fas fa-cloud-upload-alt me-1"></i> Create Package
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

@section('script')
<script>
    $(document).ready(function() {
        // Image Preview Logic
        $('.img-input').change(function() {
            const file = this.files[0];
            const previewId = $(this).data('preview');
            if (file) {
                let reader = new FileReader();
                reader.onload = function(event) {
                    $('#' + previewId).attr('src', event.target.result);
                }
                reader.readAsDataURL(file);
            }
        });

        // Live Price Calculation
        function updateFinalPrice() {
            let price = parseFloat($('#price').val()) || 0;
            let discount = parseFloat($('#discount').val()) || 0;
            let final = price - discount;
            $('#final_price_preview').text(final.toLocaleString());
        }

        $('#price, #discount').on('input', updateFinalPrice);
    });
</script>
@endsection
