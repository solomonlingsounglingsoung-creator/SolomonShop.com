
@extends('layouts.admin')

@section('content')

<style>
html, body {
    min-height: 100%;
}

#layoutSidenav,
#layoutSidenav_content,
#layoutSidenav_content main {
    background: transparent !important;
}

.categories-wrapper {
    min-height: 100vh;
    padding: 25px 20px;
    background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
}

/* HEADER */
.categories-heading {
    color: #fff;
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 0;
}

.categories-subtitle {
    color: #eeeeee;
    font-size: 14px;
    margin-top: 5px;
}

.create-category-btn {
    background: #087cff;
    color: #fff;
    border: none;
    padding: 11px 20px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: 0.3s;
}

.create-category-btn:hover {
    background: #005dcc;
    color: #fff;
    transform: translateY(-2px);
}

/* BREADCRUMB */
.categories-breadcrumb {
    background: rgba(255,255,255,0.15);
    padding: 12px 18px;
    border-radius: 8px;
    margin-top: 25px;
    margin-bottom: 25px;
}

.categories-breadcrumb a {
    color: #fff;
    text-decoration: none;
}

.categories-breadcrumb a:hover {
    color: #087cff;
}

.categories-breadcrumb .active {
    color: #ddd;
}

/* CARD */
.categories-card {
    background: #fff;
    border: none;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
}

.categories-card-header {
    background: #030f29;
    color: white;
    padding: 18px 22px;
    font-size: 17px;
    font-weight: 600;
    border: none;
}

.categories-card .card-body {
    padding: 25px;
}

/* TABLE */
.categories-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-bottom: 0;
}

.categories-table thead th {
    background: #030f29;
    color: white;
    padding: 15px;
    font-size: 14px;
    border: none;
}

.categories-table tbody td {
    padding: 15px;
    vertical-align: middle;
    color: #333;
    font-size: 14px;
    background: #fff;
}

.categories-table tbody tr:hover td {
    background: #eef5ff;
}

.categories-table th,
.categories-table td {
    border: 1px solid #dee2e6;
}

/* BUTTONS */
.edit-btn {
    background: #087cff;
    color: #fff;
    border: none;
    padding: 7px 15px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
    transition: 0.3s;
}

.edit-btn:hover {
    background: #005dcc;
    color: white;
}

.delete-btn {
    background: #dc3545;
    color: white;
    border: none;
    padding: 7px 15px;
    border-radius: 5px;
    font-size: 13px;
    transition: 0.3s;
    cursor: pointer;
}

.delete-btn:hover {
    background: #bb2d3b;
}

/* MODAL */
#deleteModal .modal-content {
    border: none;
    border-radius: 12px;
    overflow: hidden;
}

#deleteModal .modal-header {
    background: #dc3545;
    color: white;
}

#deleteModal .modal-title {
    font-weight: 600;
}

#deleteModal .modal-body {
    padding: 25px;
    font-size: 15px;
}

#deleteModal .modal-footer {
    padding: 15px 20px;
}

/* RESPONSIVE */
@media (max-width: 768px) {
    .categories-wrapper {
        padding: 20px 12px;
    }

    .categories-heading {
        font-size: 25px;
    }

    .create-category-btn {
        padding: 9px 13px;
        font-size: 13px;
    }

    .categories-card .card-body {
        padding: 12px;
    }

    .categories-table {
        min-width: 500px;
    }
}
</style>


<div class="categories-wrapper">

    <div class="container-fluid px-2">

        <!-- PAGE HEADER -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h1 class="categories-heading">Categories</h1>

                <p class="categories-subtitle">
                    Manage your bike shop categories
                </p>
            </div>

            <a href="{{ route('backend.categories.create') }}"
               class="create-category-btn">

                <i class="fas fa-plus me-2"></i>
                Create Category

            </a>

        </div>

        <!-- BREADCRUMB -->
        <ol class="breadcrumb categories-breadcrumb">

            <li class="breadcrumb-item">
                <a href="{{ route('backend.dashboard') }}">
                    Dashboard
                </a>
            </li>

            <li class="breadcrumb-item active">
                Categories
            </li>

        </ol>

        <!-- SUCCESS MESSAGE -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        <!-- ERROR MESSAGE -->
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        <!-- VALIDATION ERRORS -->
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- CATEGORY TABLE CARD -->
        <div class="card categories-card mb-4">

            <div class="card-header categories-card-header">
                <i class="fas fa-table me-2"></i>
                Categories Lists
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table categories-table">

                        <thead>
                            <tr>
                                <th width="10%">No</th>
                                <th>Name</th>
                                <th width="25%">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($categories as $category)

                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>{{ $category->name }}</strong>
                                    </td>

                                    <td>

                                        <!-- EDIT -->
                                        <a href="{{ route('backend.categories.edit', $category->id) }}"
                                           class="edit-btn me-1">

                                            <i class="fas fa-edit me-1"></i>
                                            Edit

                                        </a>

                                        <!-- DELETE -->
                                        <button
                                            type="button"
                                            class="delete-btn delete"
                                            data-id="{{ $category->id }}"
                                            data-name="{{ $category->name }}">

                                            <i class="fas fa-trash me-1"></i>
                                            Delete

                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="text-center py-4">

                                        <i class="fas fa-folder-open fa-2x mb-2 text-muted"></i>

                                        <p class="mb-0">
                                            No Categories Available
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- DELETE MODAL -->
<div class="modal fade"
     id="deleteModal"
     tabindex="-1"
     aria-labelledby="deleteModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-trash me-2"></i>
                    Delete Category
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                Are you sure you want to delete

                <strong id="categoryName"></strong>?

                <p class="text-danger small mt-2 mb-0">
                    This action cannot be undone.
                </p>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Cancel
                </button>

                <form id="deleteForm"
                      method="POST"
                      action="">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="btn btn-danger"
                            id="confirmDelete">

                        <i class="fas fa-trash me-1"></i>
                        Yes, Delete

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection


@section('script')

<script>
$(document).ready(function () {

    // Click Delete Button
    $(document).on('click', '.delete', function () {

        let id = $(this).attr('data-id');
        let name = $(this).attr('data-name');

        // Generate Delete URL
        let url = "{{ route('backend.categories.destroy', ':id') }}";
        url = url.replace(':id', id);

        // Set Form Action
        $('#deleteForm').attr('action', url);

        // Set Category Name
        $('#categoryName').text(name);

        // Show Modal
        let modalElement = document.getElementById('deleteModal');

        if (typeof bootstrap !== 'undefined') {
            let deleteModal = bootstrap.Modal.getOrCreateInstance(modalElement);
            deleteModal.show();
        } else {
            alert('Bootstrap JavaScript is not loaded!');
        }

    });

});
</script>

@endsection
