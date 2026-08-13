@extends('layouts.admin')
@section('content')

    <div class="container-fluid px-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="mt-4">Edit Wedding Package</h1>
            <a href="{{route('backend.packages.index')}}" class="btn btn-outline-danger shadow-sm mt-4">
                <i class="fas fa-times me-1"></i> Cancel
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{route('backend.packages.index')}}">Packages</a></li>
            <li class="breadcrumb-item active">Edit: {{ $package->name }}</li>
        </ol>

        <div class="card mb-5 shadow-sm border-0">
            <div class="card-header bg-warning text-dark py-3 fw-bold">
                <i class="fas fa-edit me-1"></i> Update Package Details
            </div>
            <div class="card-body p-4">
                <form action="{{route('backend.packages.update', $package->id)}}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-12 mb-4">
                            <label for="category_id" class="form-label fw-bold">Collection Category <span class="text-danger">*</span></label>
                            <select name="category_id" id="category_id" class="form-select shadow-sm @error('category_id') is-invalid @enderror">
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $package->category_id) == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="name" class="form-label fw-bold">Package Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $package->name) }}" id="name" name="name">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="qty" class="form-label fw-bold">Available Slots/Qty</label>
                            <input type="number" class="form-control @error('qty') is-invalid @enderror"
                                   value="{{ old('qty', $package->qty) }}" id="qty" name="qty">
                            @error('qty') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label fw-bold">Price (MMK) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $package->price) }}" id="price" name="price">
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="discount" class="form-label fw-bold">Discount (MMK)</label>
                            {{-- FIXED THE LINE BELOW --}}
                            <input type="number" class="form-control @error('discount') is-invalid @enderror"
                                   value="{{ old('discount', $package->discount) }}" id="discount" name="discount">
                            @error('discount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 mb-3">
                            <label for="status" class="form-label fw-bold">Package Status</label>
                            <select name="status" class="form-select">
                                <option value="available" {{ old('status', $package->status) == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="unavailable" {{ old('status', $package->status) == 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Description & Inclusions</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $package->description) }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <hr class="my-4">
                    <h5 class="mb-4 text-primary fw-bold"><i class="fas fa-images me-2"></i>Gallery Management</h5>

                    <div class="row">
                        @php $labels = ['Main Image', 'Gallery 1', 'Gallery 2', 'Gallery 3', 'Gallery 4']; @endphp
                        @for($i = 1; $i <= 5; $i++)
                            @php $field = "image$i"; @endphp
                            <div class="col-md-4 mb-4">
                                <label class="form-label fw-bold small text-muted text-uppercase">{{ $labels[$i-1] }}</label>

                                <ul class="nav nav-tabs nav-fill border-0" id="tab{{$i}}">
                                    <li class="nav-item">
                                        <button class="nav-link active py-1 small border" data-bs-toggle="tab" data-bs-target="#cur{{$i}}" type="button">Current</button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link py-1 small border" data-bs-toggle="tab" data-bs-target="#new{{$i}}" type="button">Replace</button>
                                    </li>
                                </ul>

                                <div class="tab-content border border-top-0 p-3 bg-light text-center" style="min-height: 160px;">
                                    <div class="tab-pane fade show active" id="cur{{$i}}">
                                        @if($package->$field)
                                            <img src="{{ asset('uploads/packages/'.$package->$field) }}" class="img-thumbnail" style="height: 100px; width: 100%; object-fit: cover;">
                                        @else
                                            <div class="text-muted py-4"><i class="fas fa-image fa-2x d-block"></i>Empty</div>
                                        @endif
                                    </div>
                                    <div class="tab-pane fade" id="new{{$i}}">
                                        <input type="file" name="image{{$i}}" class="form-control form-control-sm img-input" data-preview="preview{{$i}}" accept="image/*">
                                        <img id="preview{{$i}}" class="mt-2 img-thumbnail d-none" style="height: 80px;">
                                    </div>
                                </div>
                            </div>
                        @endfor {{-- CLOSED THE FOR LOOP --}}
                    </div>

                    <div class="d-grid gap-2 mt-4 pb-3">
                        <button class="btn btn-warning btn-lg shadow fw-bold text-dark" type="submit">
                            <i class="fas fa-sync-alt me-1"></i> Update Wedding Package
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
        $('.img-input').change(function() {
            const previewId = $(this).data('preview');
            const file = this.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    $('#' + previewId).attr('src', e.target.result).removeClass('d-none');
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection
