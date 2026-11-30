
@extends('layouts.admin')

@section('content')

<style>
/* PAGE BACKGROUND */
html, body {
    min-height: 100%;
}

#layoutSidenav,
#layoutSidenav_content,
#layoutSidenav_content main {
    background: transparent !important;
}

.item-edit-wrapper {
    min-height: 100vh;
    padding: 25px 20px;
    background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
}

/* HEADER */
.item-heading {
    color: #fff;
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 5px;
}

.item-subtitle {
    color: #eee;
    font-size: 14px;
}

/* BREADCRUMB */
.item-breadcrumb {
    background: rgba(255,255,255,.15);
    padding: 12px 18px;
    border-radius: 8px;
    margin: 22px 0;
}

.item-breadcrumb a {
    color: #fff;
    text-decoration: none;
}

.item-breadcrumb a:hover {
    color: #087cff;
}

.item-breadcrumb .active {
    color: #ddd;
}

/* CARD */
.item-edit-card {
    background: #fff;
    border: none;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,.2);
}

.item-card-header {
    background: #030f29;
    color: #fff;
    padding: 20px 25px;
    font-size: 18px;
    font-weight: 700;
}

.item-card-body {
    padding: 30px;
}

/* FORM */
.item-edit-card .form-label {
    color: #222;
    font-weight: 600;
    margin-bottom: 8px;
}

.item-edit-card .form-control,
.item-edit-card .form-select {
    min-height: 45px;
    border: 1px solid #ced4da;
    border-radius: 7px;
    padding: 10px 13px;
}

.item-edit-card textarea.form-control {
    min-height: 120px;
    resize: vertical;
}

.item-edit-card .form-control:focus,
.item-edit-card .form-select:focus {
    border-color: #087cff;
    box-shadow: 0 0 0 3px rgba(8,124,255,.12);
}

/* SECTION TITLE */
.form-section-title {
    color: #030f29;
    font-size: 17px;
    font-weight: 700;
    padding-bottom: 10px;
    margin: 10px 0 20px;
    border-bottom: 2px solid #087cff;
}

/* IMAGE TABS */
.image-tabs {
    border-bottom: 2px solid #dee2e6;
}

.image-tabs .nav-link {
    color: #555;
    font-weight: 600;
    border: none;
    padding: 12px 20px;
}

.image-tabs .nav-link.active {
    color: #087cff;
    background: #eef5ff;
    border-bottom: 3px solid #087cff;
}

.image-tab-content {
    background: #f8f9fa;
    border: 1px solid #dee2e6;
    border-top: none;
    padding: 25px;
    border-radius: 0 0 8px 8px;
}

/* IMAGE PREVIEW */
.current-image {
    width: 180px;
    height: 150px;
    object-fit: contain;
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 8px;
    padding: 5px;
}

.new-image-preview {
    display: none;
    margin-top: 15px;
}

.new-image-preview img {
    width: 180px;
    height: 150px;
    object-fit: contain;
    background: #fff;
    border: 2px solid #087cff;
    border-radius: 8px;
    padding: 5px;
}

.image-preview-label {
    color: #087cff;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 8px;
}

/* BUTTONS */
.update-item-btn {
    background: #087cff;
    color: #fff;
    border: none;
    border-radius: 7px;
    padding: 11px 28px;
    font-weight: 600;
    transition: .3s;
}

.update-item-btn:hover {
    background: #005dcc;
    color: #fff;
    transform: translateY(-2px);
}

.cancel-item-btn {
    background: #dc3545;
    color: #fff;
    border: none;
    border-radius: 7px;
    padding: 11px 25px;
    text-decoration: none;
    font-weight: 600;
    transition: .3s;
}

.cancel-item-btn:hover {
    background: #bb2d3b;
    color: #fff;
}

/* RESPONSIVE */
@media(max-width: 768px) {
    .item-edit-wrapper {
        padding: 20px 12px;
    }

    .item-heading {
        font-size: 25px;
    }

    .item-card-body {
        padding: 18px;
    }

    .item-card-header {
        padding: 16px 18px;
    }

    .image-tabs .nav-link {
        padding: 10px 12px;
        font-size: 13px;
    }

    .current-image,
    .new-image-preview img {
        width: 130px;
        height: 115px;
    }

    .image-tab-content {
        padding: 15px;
    }
}
</style>


<div class="item-edit-wrapper">

    <div class="container-fluid px-2">

        <!-- PAGE HEADER -->
        <div>
            <h1 class="item-heading">Edit Item</h1>

            <p class="item-subtitle">
                Update your bike shop product information
            </p>
        </div>


        <!-- BREADCRUMB -->
        <ol class="breadcrumb item-breadcrumb">

            <li class="breadcrumb-item">
                <a href="{{ route('backend.dashboard') }}">
                    Dashboard
                </a>
            </li>

            <li class="breadcrumb-item">
                <a href="{{ route('backend.items.index') }}">
                    Items
                </a>
            </li>

            <li class="breadcrumb-item active">
                Edit Item
            </li>

        </ol>


        <!-- EDIT CARD -->
        <div class="card item-edit-card mb-4">

            <div class="item-card-header d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>
                    <i class="fas fa-edit me-2"></i>
                    Edit Product Information
                </div>

                <a href="{{ route('backend.items.index') }}"
                   class="cancel-item-btn">

                    <i class="fas fa-arrow-left me-1"></i>
                    Cancel

                </a>

            </div>


            <div class="item-card-body">

                <form action="{{ route('backend.items.update', $item->id) }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf
                    @method('PUT')


                    <!-- PRODUCT DETAILS -->
                    <h5 class="form-section-title">
                        <i class="fas fa-info-circle me-2"></i>
                        Product Details
                    </h5>


                    <div class="row">

                        <!-- CODE NO -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">Code No</label>

                            <input type="text"
                                   name="code_no"
                                   class="form-control @error('code_no') is-invalid @enderror"
                                   value="{{ old('code_no', $item->code_no) }}">

                            @error('code_no')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>


                        <!-- ITEM NAME -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">Item Name</label>

                            <input type="text"
                                   name="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $item->name) }}">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>


                    <!-- PRODUCT IMAGES -->
                    <h5 class="form-section-title mt-4">
                        <i class="fas fa-images me-2"></i>
                        Product Images
                    </h5>


                    @php
                        $imageFields = [
                            1 => 'image',
                            2 => 'image_2',
                            3 => 'image_3',
                            4 => 'image_4',
                        ];
                    @endphp


                    <!-- IMAGE TABS -->
                    <ul class="nav nav-tabs image-tabs" role="tablist">

                        @foreach($imageFields as $number => $field)

                            <li class="nav-item" role="presentation">

                                <button
                                    class="nav-link {{ $number == 1 ? 'active' : '' }}"
                                    data-bs-toggle="tab"
                                    data-bs-target="#image-tab-{{ $number }}"
                                    type="button"
                                    role="tab">

                                    <i class="fas fa-image me-1"></i>
                                    Image {{ $number }}

                                </button>

                            </li>

                        @endforeach

                    </ul>


                    <div class="tab-content image-tab-content">

                        @foreach($imageFields as $number => $field)

                            <div class="tab-pane fade {{ $number == 1 ? 'show active' : '' }}"
                                 id="image-tab-{{ $number }}"
                                 role="tabpanel">

                                <div class="row">

                                    <div class="col-lg-5 mb-3">

                                        <label class="form-label">
                                            Current Image {{ $number }}
                                        </label>

                                        <div class="mt-2">

                                            @if($item->$field)

                                                <img
                                                    src="{{ asset($item->$field) }}"
                                                    alt="Current Image {{ $number }}"
                                                    class="current-image">

                                            @else

                                                <div class="text-muted py-3">
                                                    <i class="fas fa-image fa-2x mb-2"></i>
                                                    <p>No image uploaded yet.</p>
                                                </div>

                                            @endif

                                        </div>

                                    </div>


                                    <div class="col-lg-7 mb-3">

                                        <label class="form-label">
                                            Upload New Image {{ $number }}
                                        </label>

                                        <input
                                            type="file"
                                            name="{{ $field }}"
                                            accept="image/*"
                                            class="form-control @error($field) is-invalid @enderror"
                                            onchange="previewEditImage(this, 'preview-{{ $number }}')">

                                        @error($field)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror


                                        <div class="new-image-preview"
                                             id="preview-{{ $number }}">

                                            <div class="image-preview-label">
                                                <i class="fas fa-check-circle me-1"></i>
                                                New Image Preview
                                            </div>

                                            <img src="" alt="New Image Preview">

                                        </div>

                                        <small class="text-muted d-block mt-2">
                                            Leave empty to keep the current image.
                                        </small>

                                    </div>

                                </div>

                            </div>

                        @endforeach

                    </div>


                    <!-- PRICE AND STOCK -->
                    <h5 class="form-section-title mt-4">
                        <i class="fas fa-tags me-2"></i>
                        Price and Stock
                    </h5>


                    <div class="row">

                        <!-- PRICE -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">Price (MMK)</label>

                            <input type="number"
                                   name="price"
                                   min="0"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $item->price) }}">

                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>


                        <!-- DISCOUNT -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">Discount</label>

                            <input type="number"
                                   name="discount"
                                   min="0"
                                   class="form-control @error('discount') is-invalid @enderror"
                                   value="{{ old('discount', $item->discount) }}">

                            @error('discount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>


                        <!-- STOCK -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">In Stock</label>

                            <select name="in_stock"
                                    class="form-select @error('in_stock') is-invalid @enderror">

                                <option value="1"
                                    {{ old('in_stock', $item->in_stock) == '1' ? 'selected' : '' }}>
                                    Yes
                                </option>

                                <option value="0"
                                    {{ old('in_stock', $item->in_stock) == '0' ? 'selected' : '' }}>
                                    No
                                </option>

                            </select>

                            @error('in_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>


                        <!-- CATEGORY -->
                        <div class="col-md-6 mb-3">

                            <label class="form-label">Category</label>

                            <select name="category_id"
                                    class="form-select @error('category_id') is-invalid @enderror">

                                <option value="">Choose Category</option>

                                @foreach($categories as $category)

                                    <option value="{{ $category->id }}"
                                        {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>

                                        {{ $category->name }}

                                    </option>

                                @endforeach

                            </select>

                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                        </div>

                    </div>


                    <!-- DESCRIPTION -->
                    <h5 class="form-section-title mt-4">
                        <i class="fas fa-align-left me-2"></i>
                        Product Description
                    </h5>

                    <div class="mb-4">

                        <textarea
                            name="description"
                            class="form-control @error('description') is-invalid @enderror"
                            rows="5">{{ old('description', $item->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>


                    <!-- BUTTONS -->
                    <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">

                        <a href="{{ route('backend.items.index') }}"
                           class="cancel-item-btn">

                            <i class="fas fa-times me-1"></i>
                            Cancel

                        </a>

                        <button type="submit" class="update-item-btn">

                            <i class="fas fa-save me-2"></i>
                            Update Item

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>


<!-- IMAGE PREVIEW SCRIPT -->
<script>
function previewEditImage(input, previewId) {

    const previewBox = document.getElementById(previewId);
    const previewImage = previewBox.querySelector('img');

    if (input.files && input.files[0]) {

        const file = input.files[0];

        if (!file.type.startsWith('image/')) {
            input.value = '';
            previewBox.style.display = 'none';
            alert('Please select a valid image file.');
            return;
        }

        const reader = new FileReader();

        reader.onload = function(event) {
            previewImage.src = event.target.result;
            previewBox.style.display = 'block';
        };

        reader.readAsDataURL(file);

    } else {

        previewBox.style.display = 'none';

    }
}
</script>

@endsection
