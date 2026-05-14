@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: #1b2559;">Orders</h2>
            <p class="text-muted fw-500">Order overview (basic).</p>
        </div>
    </div>

    <div class="card-saas">
        <div class="table-responsive">
            <table class="table table-premium align-middle mb-0">
                <thead>
                    <tr>
                        <th class="px-4">Order #</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th class="text-end px-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="4" class="text-center py-5">
                            <i class="fa-solid fa-receipt fs-1 text-muted mb-3"></i>
                            <p class="text-muted fw-bold">Order management not fully implemented yet.</p>
                            <p class="text-muted small">This is a UI placeholder so the menu is clickable.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

