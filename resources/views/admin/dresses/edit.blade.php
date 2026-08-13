@extends('layouts.admin')
@section('content')

    <div class="container-fluid px-4">
        <h1 class="mt-4">Edit Dress</h1>
        <div class="d-flex justify-content-between align-items-center mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{route('backend.dashboard')}}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{route('backend.dresses.index')}}">Dresses</a></li>
                <li class="breadcrumb-item active">Edit Dress</li>
            </ol>
            <a href="{{route('backend.dresses.index')}}" class="btn btn-danger">Cancel</a>
        </div>
    </div>

    <div class="card mb-4 m-4 shadow-sm">
        <div class="card-header bg-warning text-dark fw-bold">
            <i class="fas fa-edit me-1"></i> Update Dress Details
        </div>
        <div class="card-body">
            <form action="{{route('backend.dresses.update', $dress->id)}}" method="post" enctype="multipart/form-data">
                @csrf
                @method('put')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label fw-bold">Dress Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                               value="{{old('name', $dress->name)}}" id="name" name="name">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="category_id" class="form-label fw-bold">Category</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $dress->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Discount (MMK)</label>
                        <input type="number" name="discount" class="form-control @error('discount') is-invalid @enderror"
                               value="{{old('discount', $dress->discount)}}">
                        @error('discount') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Rental Price (MMK)</label>
                        <input type="number" name="rental_price" class="form-control @error('rental_price') is-invalid @enderror"
                               value="{{old('rental_price', $dress->rental_price)}}">
                        @error('rental_price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Size</label>
                        <select name="size" class="form-select">
                            @foreach(['S', 'M', 'L', 'XL'] as $size)
                                <option value="{{ $size }}" {{ old('size', $dress->size) == $size ? 'selected' : '' }}>{{ $size }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">Color</label>
                        <input type="text" name="color" class="form-control" value="{{old('color', $dress->color)}}">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label for="gender" class="form-label fw-bold">Gender</label>
                        <select name="gender" class="form-select">
                            <option value="female" {{ old('gender', $dress->gender) == 'female' ? 'selected' : '' }}>Female</option>
                            <option value="male" {{ old('gender', $dress->gender) == 'male' ? 'selected' : '' }}>Male</option>
                            <option value="unisex" {{ old('gender', $dress->gender) == 'unisex' ? 'selected' : '' }}>Unisex</option>
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="{{old('quantity', $dress->quantity)}}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="available" {{ old('status', $dress->status) == 'available' ? 'selected' : '' }}>Available</option>
                            <option value="rented" {{ old('status', $dress->status) == 'rented' ? 'selected' : '' }}>Rented</option>
                            <option value="maintenance" {{ old('status', $dress->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Description</label>
                    <textarea name="description" class="form-control" rows="3">{{ old('description', $dress->description) }}</textarea>
                </div>

                <hr>
                <h5 class="mb-3 text-primary"><i class="fas fa-images me-2"></i>Media Management</h5>

                <div class="row">
                    @php
                        $imageFields = [
                            'image' => 'Main Image',
                            'detail_image1' => 'Detail Image 1',
                            'detail_image2' => 'Detail Image 2'
                        ];
                    @endphp

                    @foreach($imageFields as $field => $label)
                    <div class="col-md-4 mb-3">
                        <label class="form-label fw-bold">{{ $label }}</label>
                        <ul class="nav nav-tabs nav-justified" id="{{ $field }}Tab" role="tablist">
                            <li class="nav-item">
                                <button class="nav-link active py-1" data-bs-toggle="tab" data-bs-target="#cur-{{ $field }}" type="button">Current</button>
                            </li>
                            <li class="nav-item">
                                <button class="nav-link py-1" data-bs-toggle="tab" data-bs-target="#new-{{ $field }}" type="button">New</button>
                            </li>
                        </ul>
                        <div class="tab-content border p-2 border-top-0 bg-light text-center" style="min-height: 120px;">
                            <div class="tab-pane fade show active" id="cur-{{ $field }}">
                                @if($dress->$field)
                                    <img src="{{ asset($dress->$field) }}" class="img-thumbnail" style="height: 100px; width: 100%; object-fit: contain;">
                                @else
                                    <div class="py-4 text-muted small">No Image Uploaded</div>
                                @endif
                            </div>
                            <div class="tab-pane fade" id="new-{{ $field }}">
                                <input type="file" class="form-control form-control-sm mt-3" name="{{ $field }}" accept="image/*">
                                <p class="small text-muted mt-2">Upload only if changing</p>
                            </div>
                        </div>
                        @error($field) <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    @endforeach
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button class="btn btn-warning fw-bold text-dark" type="submit">
                        <i class="fas fa-save me-2"></i>Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

@endsection
