
@extends('layouts.admin')

@section('content')

<style>

/* =========================
   PAGE BACKGROUND
========================= */

html, body {
    min-height: 100%;
}

#layoutSidenav,
#layoutSidenav_content,
#layoutSidenav_content main {
    background: transparent !important;
}

.category-create-wrapper {
    min-height: 100vh;
    padding: 30px 20px;
    background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
}


/* =========================
   PAGE HEADING
========================= */

.category-page-title {
    color: white;
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 5px;
}

.category-page-subtitle {
    color: #eeeeee;
    font-size: 14px;
    margin-bottom: 25px;
}


/* =========================
   FORM CARD
========================= */

.category-create-card {
    max-width: 850px;
    margin: 0 auto;
    border: none;
    border-radius: 12px;
    overflow: hidden;
    background: white;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.category-create-card .card-header {
    background: #030f29;
    color: white;
    padding: 20px 25px;
    border: none;
}

.category-create-card .card-header h4 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
}

.category-create-card .card-body {
    padding: 30px;
}


/* =========================
   FORM INPUT
========================= */

.category-create-card .form-label {
    font-weight: 600;
    color: #222;
    margin-bottom: 9px;
}

.category-create-card .form-control {
    padding: 12px 14px;
    border-radius: 7px;
    border: 1px solid #ced4da;
    font-size: 14px;
}

.category-create-card .form-control:focus {
    border-color: #087cff;
    box-shadow: 0 0 0 0.2rem rgba(8,124,255,0.15);
}


/* =========================
   IMAGE UPLOAD
========================= */

.image-upload-box {
    padding: 30px 20px;
    background: #f8f9fa;
    border: 2px dashed #b8c4d1;
    border-radius: 10px;
    text-align: center;
    transition: 0.3s;
}

.image-upload-box:hover {
    border-color: #087cff;
    background: #f1f7ff;
}

.image-upload-box .upload-icon {
    font-size: 45px;
    color: #087cff;
    margin-bottom: 15px;
}

.image-upload-box p {
    color: #666;
    font-size: 13px;
    margin-top: 12px;
}


/* =========================
   IMAGE PREVIEW
========================= */

.category-image-preview {
    display: block;
    width: 100%;
    max-width: 350px;
    height: 230px;
    object-fit: contain;
    margin: 20px auto 0;
    padding: 10px;
    background: white;
    border: 1px solid #dee2e6;
    border-radius: 10px;
}


/* =========================
   BUTTONS
========================= */

.category-create-btn {
    background: #087cff;
    color: white;
    border: none;
    padding: 12px 30px;
    border-radius: 7px;
    font-weight: 600;
    transition: 0.3s;
}

.category-create-btn:hover {
    background: #005dcc;
    color: white;
    transform: translateY(-2px);
}

.category-cancel-btn {
    background: #6c757d;
    color: white;
    padding: 12px 25px;
    border-radius: 7px;
    text-decoration: none;
    font-weight: 600;
    transition: 0.3s;
}

.category-cancel-btn:hover {
    background: #565e64;
    color: white;
}


/* =========================
   RESPONSIVE
========================= */

@media (max-width: 576px) {

    .category-create-wrapper {
        padding: 20px 10px;
    }

    .category-page-title {
        font-size: 25px;
    }

    .category-create-card .card-body {
        padding: 18px;
    }

    .category-image-preview {
        height: 180px;
    }

    .category-create-btn,
    .category-cancel-btn {
        width: 100%;
        text-align: center;
    }

}

</style>


<div class="category-create-wrapper">

    <div class="container-fluid px-2">

        <!-- PAGE TITLE -->

        <div class="category-page-title">
            Create Category
        </div>

        <p class="category-page-subtitle">
            Add a new category to your bike shop
        </p>


        <!-- CREATE CATEGORY CARD -->

        <div class="card category-create-card">

            <div class="card-header">

                <h4>
                    <i class="fas fa-folder-plus me-2"></i>
                    Create New Category
                </h4>

            </div>


            <div class="card-body">

                <form
                    action="{{ route('backend.categories.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >

                    @csrf


                    <!-- CATEGORY NAME -->

                    <div class="mb-4">

                        <label class="form-label">
                            Category Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Enter category name"
                            value="{{ old('name') }}"
                        >

                        @error('name')

                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>

                        @enderror

                    </div>


                    <!-- CATEGORY IMAGE -->

                    <div class="mb-4">

                        <label class="form-label">
                            Category Image
                        </label>


                        <div class="image-upload-box">

                            <i class="fas fa-cloud-upload-alt upload-icon"></i>

                            <input
                                type="file"
                                name="image"
                                id="categoryImage"
                                accept="image/*"
                                class="form-control @error('image') is-invalid @enderror"
                            >

                            @error('image')

                                <div class="invalid-feedback text-start">
                                    {{ $message }}
                                </div>

                            @enderror

                            <p>
                                Select an image for your category.
                                Supported formats: JPG, PNG, WEBP.
                            </p>


                            <!-- IMAGE PREVIEW -->

                            <img
                                id="imagePreview"
                                class="category-image-preview d-none"
                                alt="Category Image Preview"
                            >

                        </div>

                    </div>


                    <!-- FORM BUTTONS -->

                    <div class="d-flex justify-content-center flex-wrap gap-3 mt-4">

                        <button
                            type="submit"
                            class="category-create-btn"
                        >

                            <i class="fas fa-plus me-2"></i>
                            Create Category

                        </button>


                        <a
                            href="{{ route('backend.categories.index') }}"
                            class="category-cancel-btn"
                        >

                            <i class="fas fa-times me-2"></i>
                            Cancel

                        </a>

                    </div>


                </form>

            </div>

        </div>

    </div>

</div>


@endsection


@section('script')

<script>

$(document).ready(function () {

    // Image Preview

    $('#categoryImage').on('change', function (event) {

        const file = event.target.files[0];

        if (file) {

            const reader = new FileReader();

            reader.onload = function (e) {

                $('#imagePreview')
                    .attr('src', e.target.result)
                    .removeClass('d-none');

            };

            reader.readAsDataURL(file);

        } else {

            $('#imagePreview')
                .attr('src', '')
                .addClass('d-none');

        }

    });

});

</script>

@endsection
