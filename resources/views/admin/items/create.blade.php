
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

.item-create-wrapper {
    min-height: 100vh;
    padding: 30px 20px;
    background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
}

/* PAGE HEADER */
.item-page-title {
    color: #fff;
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 5px;
}

.item-page-subtitle {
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

.item-breadcrumb .active {
    color: #ddd;
}

/* FORM CARD */
.item-form-card {
    background: #fff;
    border: none;
    border-radius: 13px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,.22);
}

.item-form-header {
    background: #030f29;
    color: #fff;
    padding: 20px 25px;
    font-size: 18px;
    font-weight: 700;
}

.item-form-body {
    padding: 30px;
}

/* FORM ELEMENTS */
.item-form-card .form-label {
    color: #222;
    font-weight: 600;
    margin-bottom: 8px;
}

.item-form-card .form-control,
.item-form-card .form-select {
    min-height: 45px;
    border: 1px solid #ced4da;
    border-radius: 7px;
    padding: 10px 13px;
}

.item-form-card textarea.form-control {
    min-height: 130px;
    resize: vertical;
}

.item-form-card .form-control:focus,
.item-form-card .form-select:focus {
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

/* IMAGE PREVIEW */
.image-preview-box {
    margin-top: 12px;
    display: none;
}

.image-preview-box img {
    width: 130px;
    height: 110px;
    object-fit: cover;
    border-radius: 8px;
    border: 2px solid #dee2e6;
    padding: 3px;
    background: #fff;
}

/* BUTTONS */
.create-item-btn {
    background: #087cff;
    color: #fff;
    border: none;
    border-radius: 7px;
    padding: 11px 30px;
    font-weight: 600;
    transition: .3s;
}

.create-item-btn:hover {
    background: #005dcc;
    color: #fff;
    transform: translateY(-2px);
}

.cancel-item-btn {
    background: #6c757d;
    color: #fff;
    border-radius: 7px;
    padding: 11px 25px;
    text-decoration: none;
    font-weight: 600;
}

.cancel-item-btn:hover {
    background: #565e64;
    color: #fff;
}

/* RESPONSIVE */
@media(max-width: 768px) {
    .item-create-wrapper {
        padding: 20px 12px;
    }

    .item-page-title {
        font-size: 25px;
    }

    .item-form-body {
        padding: 18px;
    }

    .item-form-header {
        padding: 16px 18px;
    }

    .image-preview-box img {
        width: 100px;
        height: 90px;
    }
}
</style>


<div class="item-create-wrapper">

    <div class="container-fluid px-2">

        <!-- PAGE HEADER -->
        <div class="mb-3">
            <h1 class="item-page-title">Create Item</h1>
            <p class="item-page-subtitle">
                Add a new product to your bike shop
            </p>
        </div>

        <!-- BREADCRUMB -->
        <ol class="breadcrumb item-breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('backend.dashboard') }}">Dashboard</a>
            </li>

            <li class="breadcrumb-item">
                <a href="{{ route('backend.items.index') }}">Items</a>
            </li>

            <li class="breadcrumb-item active">
                Create Item
            </li>
        </ol>


        <!-- FORM CARD -->
        <div class="card item-form-card mb-4">

            <div class="item-form-header">
                <i class="fas fa-bicycle me-2"></i>
                Item Information
            </div>

            <div class="item-form-body">

                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('backend.items.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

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
                                   placeholder="IT-001"
                                   value="{{ old('code_no') }}">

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
                                   placeholder="Enter item name"
                                   value="{{ old('name') }}">

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- PRICE -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Price (MMK)</label>

                            <input type="number"
                                   name="price"
                                   min="0"
                                   class="form-control @error('price') is-invalid @enderror"
                                   placeholder="Enter price"
                                   value="{{ old('price') }}">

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
                                   placeholder="Enter discount"
                                   value="{{ old('discount') }}">

                            @error('discount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- IN STOCK -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">In Stock</label>

                            <select name="in_stock"
                                    class="form-select @error('in_stock') is-invalid @enderror">

                                <option value="1" {{ old('in_stock', '1') == '1' ? 'selected' : '' }}>
                                    Yes
                                </option>

                                <option value="0" {{ old('in_stock') == '0' ? 'selected' : '' }}>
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
                                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- DESCRIPTION -->
                        <div class="col-12 mb-4">
                            <label class="form-label">Description</label>

                            <textarea name="description"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Enter product description">{{ old('description') }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>


                    <!-- PRODUCT IMAGES -->
                    <h5 class="form-section-title">
                        <i class="fas fa-images me-2"></i>
                        Product Images
                    </h5>

                    <div class="row">

                        @foreach([
                            'image' => 'Main Image (Required)',
                            'image_2' => 'Image 2 (Optional)',
                            'image_3' => 'Image 3 (Optional)',
                            'image_4' => 'Image 4 (Optional)'
                        ] as $field => $label)

                            <div class="col-md-6 mb-4">

                                <label class="form-label">
                                    {{ $label }}
                                </label>

                                <input type="file"
                                       name="{{ $field }}"
                                       accept="image/*"
                                       class="form-control @error($field) is-invalid @enderror"
                                       onchange="previewItemImage(this, '{{ $field }}Preview')">

                                @error($field)
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror

                                <div class="image-preview-box" id="{{ $field }}Preview">
                                    <img src="" alt="Image Preview">
                                </div>

                            </div>

                        @endforeach

                    </div>


                    <!-- FORM BUTTONS -->
                    <div class="d-flex justify-content-center flex-wrap gap-3 mt-3">

                        <a href="{{ route('backend.items.index') }}"
                           class="cancel-item-btn">
                            <i class="fas fa-arrow-left me-1"></i>
                            Cancel
                        </a>

                        <button type="submit" class="create-item-btn">
                            <i class="fas fa-plus me-2"></i>
                            Create Item
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

</div>


<script>
function previewItemImage(input, previewId) {

    const previewBox = document.getElementById(previewId);
    const previewImage = previewBox.querySelector('img');

    if (input.files && input.files[0]) {

        const file = input.files[0];

        if (!file.type.startsWith('image/')) {
            input.value = '';
            previewBox.style.display = 'none';
            alert('Please select an image file.');
            return;
        }

        const reader = new FileReader();

        reader.onload = function(e) {
            previewImage.src = e.target.result;
            previewBox.style.display = 'block';
        };

        reader.readAsDataURL(file);

    } else {
        previewBox.style.display = 'none';
    }
}
</script>

@endsection
