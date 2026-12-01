@extends('templates.backend.master')

@section('page-title', 'Facilities Management')
@section('page-link', route('admin.facilities.index'))

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/backend/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend/css/sweetalert2.min.css') }}">
@endpush

@section('content')
    @if (session('success'))
        <script>document.addEventListener('DOMContentLoaded', () => toastr.success(@json(session('success')), 'Success'));</script>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="d-flex align-items-center gap-2">
                    <label for="filter-status" class="form-label mb-0 fw-semibold">Status</label>
                    <select id="filter-status" class="form-select form-select-sm" style="width: 150px">
                        <option value="all">All</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
                @can('create facilities')
                    <a href="{{ route('admin.facilities.create') }}" class="btn btn-primary">
                        <i class="ti ti-plus me-1"></i>Add facility
                    </a>
                @endcan
            </div>

            <div class="table-responsive">
                <table id="facilities-table" class="table table-striped table-bordered align-middle w-100">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Caption</th>
                            <th>Location</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script src="{{ asset('assets/backend/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/backend/js/sweetalert2.min.js') }}"></script>
    <script>
        $(function () {
            const table = $('#facilities-table').DataTable({
                processing: true,
                serverSide: true,
                searchDelay: 400,
                ajax: {
                    url: @json(route('admin.facilities.index')),
                    data: data => data.status = $('#filter-status').val()
                },
                columns: [
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'image', orderable: false, searchable: false },
                    { data: 'name', name: 'name' },
                    { data: 'caption', name: 'caption', defaultContent: '' },
                    { data: 'location', name: 'location', defaultContent: '' },
                    { data: 'sort_order', name: 'sort_order' },
                    { data: 'status', orderable: false, searchable: false },
                    { data: 'action', orderable: false, searchable: false }
                ]
            });

            $('#filter-status').on('change', () => table.ajax.reload());

            $('#facilities-table').on('click', '.btn-toggle-status', function () {
                const url = @json(route('admin.facilities.toggle-active', ':id')).replace(':id', this.dataset.id);
                $.post(url, { _token: @json(csrf_token()), _method: 'PUT' })
                    .done(response => {
                        toastr.success(response.message, 'Success');
                        table.ajax.reload(null, false);
                    })
                    .fail(() => toastr.error('The facility status could not be updated.', 'Error'));
            });

            $('#facilities-table').on('click', '.btn-delete', function () {
                const id = this.dataset.id;
                Swal.fire({
                    title: 'Move this facility to the Recycle Bin?',
                    text: 'The facility can be restored later.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Move to Recycle Bin'
                }).then(result => {
                    if (!result.isConfirmed) return;
                    const url = @json(route('admin.facilities.destroy', ':id')).replace(':id', id);
                    $.ajax({
                        url,
                        method: 'POST',
                        data: { _token: @json(csrf_token()), _method: 'DELETE' }
                    }).done(response => {
                        toastr.success(response.message, 'Success');
                        table.ajax.reload(null, false);
                    }).fail(() => toastr.error('The facility could not be deleted.', 'Error'));
                });
            });
        });
    </script>
@endpush
