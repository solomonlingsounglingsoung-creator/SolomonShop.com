
@extends('layouts.admin')

@section('content')

<style>
    .payments-wrapper {
        min-height: 100vh;
        padding: 30px 20px;
        background: linear-gradient(135deg, #5e6060, #bfbaba, #141414);
    }

    .payments-title {
        color: #fff;
        font-size: 30px;
        font-weight: 700;
    }

    .payments-subtitle {
        color: #e8e8e8;
    }

    .payments-card {
        background: #fff;
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 8px 25px rgba(0, 0, 0, .2);
    }

    .payments-card-header {
        background: #030f29;
        color: #fff;
        padding: 18px 22px;
        font-size: 18px;
        font-weight: 600;
    }

    .payments-table {
        margin-bottom: 0;
        vertical-align: middle;
        min-width: 550px;
    }

    .payments-table thead th {
        background: #030f29;
        color: #fff;
        padding: 15px;
        white-space: nowrap;
    }

    .payments-table tbody td {
        padding: 14px 15px;
        color: #333;
    }

    .payments-table tbody tr:hover {
        background: #f1f6ff;
    }

    .payment-edit-btn {
        background: #087cff;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 7px 15px;
        text-decoration: none;
        transition: .3s;
    }

    .payment-edit-btn:hover {
        background: #0056b3;
        color: #fff;
    }

    .payment-delete-btn {
        background: #dc3545;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 7px 15px;
        transition: .3s;
    }

    .payment-delete-btn:hover {
        background: #b02a37;
    }

    .payment-create-btn {
        background: #087cff;
        color: #fff;
        border: none;
        border-radius: 8px;
        padding: 10px 18px;
        text-decoration: none;
        font-weight: 600;
    }

    .payment-create-btn:hover {
        background: #0056b3;
        color: #fff;
    }

    .payments-breadcrumb {
        background: rgba(255, 255, 255, .15);
        padding: 12px 18px;
        border-radius: 8px;
    }

    .payments-breadcrumb a {
        color: #fff;
        text-decoration: none;
    }

    .payments-breadcrumb .active {
        color: #ddd;
    }

    .payments-empty {
        padding: 35px !important;
        text-align: center;
        color: #777 !important;
    }

    @media (max-width: 768px) {
        .payments-wrapper {
            padding: 20px 10px;
        }

        .payments-title {
            font-size: 24px;
        }

        .payment-actions {
            margin-top: 15px;
        }

        .payments-card-header {
            font-size: 16px;
        }
    }
</style>

<div class="payments-wrapper">

    <div class="container-fluid px-2">

        {{-- Page Heading --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">

            <div>
                <h1 class="payments-title mt-2">Payments</h1>
                <p class="payments-subtitle mb-0">
                    Manage your payment methods
                </p>
            </div>

            <div class="payment-actions d-flex flex-wrap gap-2">

                <a href="{{ route('backend.payments.create') }}"
                   class="payment-create-btn">
                    <i class="fas fa-plus me-1"></i>
                    Create Payment
                </a>

                <a href="{{ route('shop') }}"
                   class="btn btn-light">
                    <i class="fas fa-home me-1"></i>
                    Home
                </a>

            </div>

        </div>

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb payments-breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="{{ route('backend.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Payments</li>
            </ol>
        </nav>

        {{-- Payments Table --}}
        <div class="payments-card">

            <div class="payments-card-header">
                <i class="fas fa-credit-card me-2"></i>
                Payment Methods
            </div>

            <div class="card-body p-3">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover payments-table">

                        <thead>
                            <tr>
                                <th style="width: 80px;">No.</th>
                                <th>Payment Name</th>
                                <th class="text-center" style="width: 220px;">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($payments as $payment)

                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        <strong>{{ $payment->name }}</strong>
                                    </td>

                                    <td class="text-center">

                                        <a href="{{ route('backend.payments.edit', $payment->id) }}"
                                           class="payment-edit-btn me-1">
                                            <i class="fas fa-edit me-1"></i>
                                            Edit
                                        </a>

                                        <button type="button"
                                                class="payment-delete-btn delete"
                                                data-id="{{ $payment->id }}"
                                                data-name="{{ $payment->name }}">
                                            <i class="fas fa-trash me-1"></i>
                                            Delete
                                        </button>

                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="3" class="payments-empty">
                                        <i class="fas fa-credit-card fa-2x mb-2"></i>
                                        <p class="mb-0">No payment methods found.</p>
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

{{-- Delete Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1"
     aria-labelledby="deleteModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-danger text-white">

                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-trash me-2"></i>
                    Delete Payment
                </h5>

                <button type="button"
                        class="btn-close btn-close-white"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>

            <div class="modal-body">

                Are you sure you want to delete
                <strong id="paymentName"></strong>?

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

                <form action="" id="deleteForm" method="POST">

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

        const deleteButton = event.target.closest('.delete');

        if (!deleteButton) {
            return;
        }

        const id = deleteButton.dataset.id;
        const name = deleteButton.dataset.name;

        // Generate correct Laravel DELETE URL
        let url = "{{ route('backend.payments.destroy', ':id') }}";
        url = url.replace(':id', id);

        // Set form action
        document.getElementById('deleteForm').action = url;

        // Show payment name in modal
        document.getElementById('paymentName').textContent = name;

        // Open Bootstrap 5 modal
        const modalElement = document.getElementById('deleteModal');

        const modal = bootstrap.Modal.getOrCreateInstance(modalElement);

        modal.show();

    });

});
</script>

@endsection
