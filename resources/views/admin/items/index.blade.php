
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

.items-wrapper {
    min-height: 100vh;
    padding: 25px 20px;
    background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
}

/* PAGE HEADER */
.items-heading {
    color: #fff;
    font-size: 30px;
    font-weight: 700;
    margin-bottom: 0;
}

.items-subtitle {
    color: #eee;
    font-size: 14px;
    margin-top: 5px;
}

.create-item-btn {
    background: #087cff;
    color: #fff;
    border: none;
    padding: 11px 20px;
    border-radius: 8px;
    font-weight: 600;
    text-decoration: none;
    transition: .3s;
}

.create-item-btn:hover {
    background: #005dcc;
    color: #fff;
    transform: translateY(-2px);
}

/* BREADCRUMB */
.items-breadcrumb {
    background: rgba(255,255,255,.15);
    padding: 12px 18px;
    border-radius: 8px;
    margin-top: 25px;
    margin-bottom: 25px;
}

.items-breadcrumb a {
    color: #fff;
    text-decoration: none;
}

.items-breadcrumb a:hover {
    color: #087cff;
}

.items-breadcrumb .active {
    color: #ddd;
}

/* CARD */
.items-card {
    background: #fff;
    border: none;
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 8px 25px rgba(0,0,0,.2);
}

.items-card-header {
    background: #030f29;
    color: white;
    padding: 18px 22px;
    font-size: 17px;
    font-weight: 600;
    border: none;
}

.items-card .card-body {
    padding: 25px;
}

/* TABLE */
.items-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-bottom: 0;
}

.items-table thead th {
    background: #030f29;
    color: white;
    padding: 15px;
    font-size: 13px;
    white-space: nowrap;
    border: 1px solid #26354c;
}

.items-table tbody td {
    padding: 14px;
    vertical-align: middle;
    color: #333;
    font-size: 14px;
    background: #fff;
    border: 1px solid #dee2e6;
}

.items-table tbody tr:hover td {
    background: #eef5ff;
}

/* STOCK BADGE */
.stock-yes {
    background: #198754;
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 12px;
}

.stock-no {
    background: #dc3545;
    color: white;
    padding: 5px 10px;
    border-radius: 5px;
    font-size: 12px;
}

/* ACTION BUTTONS */
.edit-btn {
    background: #087cff;
    color: #fff;
    border: none;
    padding: 7px 13px;
    border-radius: 5px;
    text-decoration: none;
    font-size: 13px;
}

.edit-btn:hover {
    background: #005dcc;
    color: #fff;
}

.delete-btn {
    background: #dc3545;
    color: white;
    border: none;
    padding: 7px 13px;
    border-radius: 5px;
    font-size: 13px;
}

.delete-btn:hover {
    background: #bb2d3b;
}

/* DELETE MODAL */
#deleteModal .modal-content {
    border: none;
    border-radius: 12px;
    overflow: hidden;
}

#deleteModal .modal-header {
    background: #dc3545;
    color: white;
}

#deleteModal .modal-body {
    padding: 25px;
    font-size: 15px;
}

/* RESPONSIVE */
@media(max-width: 768px) {

    .items-wrapper {
        padding: 20px 12px;
    }

    .items-heading {
        font-size: 25px;
    }

    .items-card .card-body {
        padding: 12px;
    }

    .items-table {
        min-width: 850px;
    }

    .create-item-btn {
        padding: 9px 13px;
        font-size: 13px;
    }
}

</style>


<div class="items-wrapper">

    <div class="container-fluid px-2">

        <!-- PAGE HEADER -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

            <div>
                <h1 class="items-heading">Items</h1>

                <p class="items-subtitle">
                    Manage your bike shop products
                </p>
            </div>

            <a href="{{ route('backend.items.create') }}"
               class="create-item-btn">

                <i class="fas fa-plus me-2"></i>
                Create Item

            </a>

        </div>


        <!-- BREADCRUMB -->
        <ol class="breadcrumb items-breadcrumb">

            <li class="breadcrumb-item">
                <a href="{{ route('backend.dashboard') }}">
                    Dashboard
                </a>
            </li>

            <li class="breadcrumb-item active">
                Items
            </li>

        </ol>


        <!-- SUCCESS / ERROR MESSAGE -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert">
                </button>
            </div>
        @endif


        <!-- ITEMS CARD -->
        <div class="card items-card mb-4">

            <div class="card-header items-card-header">

                <i class="fas fa-table me-2"></i>
                Items Lists

            </div>


            <div class="card-body">

                <div class="table-responsive">

                    <table class="table items-table">

                        <thead>
                            <tr>
                                <th width="5%">No.</th>
                                <th>Code No</th>
                                <th>Item Name</th>
                                <th>Price</th>
                                <th>In Stock</th>
                                <th>Category</th>
                                <th width="20%">Action</th>
                            </tr>
                        </thead>


                        <tbody>

                            @php
                                $i = 1;
                            @endphp

                            @forelse ($items as $item)

                                <tr>

                                    <td>{{ $i++ }}</td>

                                    <td>
                                        {{ $item->code_no }}
                                    </td>

                                    <td>
                                        <strong>
                                            {{ $item->name }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ number_format($item->price) }} MMK
                                    </td>

                                    <td>
                                        @if($item->in_stock)
                                            <span class="stock-yes">Available</span>
                                        @else
                                            <span class="stock-no">Out of Stock</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $item->category->name ?? 'No Category' }}
                                    </td>

                                    <td>

                                        <a href="{{ route('backend.items.edit', $item->id) }}"
                                           class="edit-btn">

                                            <i class="fas fa-edit me-1"></i>
                                            Edit

                                        </a>

                                        <button
                                            type="button"
                                            class="delete-btn delete"
                                            data-id="{{ $item->id }}">

                                            <i class="fas fa-trash me-1"></i>
                                            Delete

                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-4">

                                        <i class="fas fa-box-open fa-2x text-muted mb-2"></i>

                                        <p class="mb-0">
                                            No Items Available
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
                    Delete Item

                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal">
                </button>

            </div>


            <div class="modal-body">

                Are you sure you want to delete this item?

                <p class="text-danger mt-2 mb-0">
                    This action cannot be undone.
                </p>

            </div>


            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">

                    Cancel

                </button>


                <form action=""
                      id="deleteForm"
                      method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">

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
document.addEventListener('DOMContentLoaded', function () {

    document.addEventListener('click', function (event) {

        const button = event.target.closest('.delete');

        if (!button) {
            return;
        }

        const id = button.dataset.id;

        // Laravel resource delete route
        let url = "{{ route('backend.items.destroy', ':id') }}";

        url = url.replace(':id', id);

        // Set delete form action
        document.getElementById('deleteForm').action = url;

        // Open Bootstrap 5 modal
        const modalElement = document.getElementById('deleteModal');

        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

        modal.show();

    });

});
</script>

@endsection
