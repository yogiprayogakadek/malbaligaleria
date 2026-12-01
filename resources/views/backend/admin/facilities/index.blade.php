@extends('templates.backend.master')

@section('page-title', 'Facilities Management')
@section('page-link', route('admin.facilities.index'))

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/backend/css/dataTables.bootstrap5.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/backend/css/sweetalert2.min.css') }}">
@endpush

@section('content')
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', () => toastr.success(@json(session('success')), 'Success'));
        </script>
    @endif

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div class="d-flex gap-2 align-items-center flex-wrap">
                            @can('edit facilities')
                                <button type="button" class="btn btn-danger-subtle text-danger btn-batch-status" data-active="0" disabled>
                                    <i class="ti ti-x me-1"></i>Batch Disable
                                </button>
                                <button type="button" class="btn btn-success-subtle text-success btn-batch-status" data-active="1" disabled>
                                    <i class="ti ti-check me-1"></i>Batch Enable
                                </button>
                                <button type="button" class="btn btn-info-subtle text-info btn-batch-clear-sort" disabled>
                                    <i class="ti ti-arrows-sort me-1"></i>Batch Reset Sort Order
                                </button>
                            @endcan

                            <div class="ms-md-3 d-flex align-items-center gap-2">
                                <label for="filter-status" class="form-label mb-0 text-nowrap fw-semibold fs-2">Filter Status:</label>
                                <select id="filter-status" class="form-select form-select-sm" style="width:140px;cursor:pointer">
                                    <option value="all">All / Semua</option>
                                    <option value="active">Active</option>
                                    <option value="inactive">Inactive</option>
                                </select>
                            </div>
                        </div>

                        @can('create facilities')
                            <a href="{{ route('admin.facilities.create') }}" class="btn btn-primary">
                                <i class="ti ti-plus me-1"></i>Add New Facility
                            </a>
                        @endcan
                    </div>

                    <div class="table-responsive">
                        <table id="facilities-table" class="table table-striped table-bordered align-middle w-100">
                            <thead>
                                <tr>
                                    <th style="width:30px" class="text-center">
                                        @can('edit facilities')
                                            <input type="checkbox" id="select-all" class="form-check-input" aria-label="Select all facilities">
                                        @endcan
                                    </th>
                                    <th>No.</th>
                                    <th>Image</th>
                                    <th>Facility Information</th>
                                    <th>Sort Order</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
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
                searchDelay: 500,
                ajax: {
                    url: @json(route('admin.facilities.index')),
                    data: function (data) {
                        data.status = $('#filter-status').val();
                    }
                },
                columns: [
                    { data: 'checkbox', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'DT_RowIndex', orderable: false, searchable: false },
                    { data: 'image', orderable: false, searchable: false },
                    { data: 'information', name: 'name', orderable: false },
                    { data: 'sort_order', name: 'sort_order' },
                    { data: 'status', orderable: false, searchable: false },
                    { data: 'action', orderable: false, searchable: false }
                ],
                drawCallback: resetSelection
            });

            function selectedIds() {
                return $('.select-facility:checked').map(function () { return this.value; }).get();
            }

            function updateBatchButtons() {
                const hasSelection = selectedIds().length > 0;
                $('.btn-batch-status, .btn-batch-clear-sort').prop('disabled', !hasSelection);
                if (!hasSelection) $('#select-all').prop('checked', false);
            }

            function resetSelection() {
                $('#select-all').prop('checked', false);
                updateBatchButtons();
            }

            $('#filter-status').on('change', () => table.ajax.reload());

            $('#select-all').on('change', function () {
                $('.select-facility').prop('checked', this.checked);
                updateBatchButtons();
            });

            $('#facilities-table').on('change', '.select-facility', function () {
                const total = $('.select-facility').length;
                $('#select-all').prop('checked', total > 0 && $('.select-facility:checked').length === total);
                updateBatchButtons();
            });

            $('.btn-batch-status').on('click', function () {
                const isActive = Number(this.dataset.active);
                const ids = selectedIds();
                Swal.fire({
                    title: isActive ? 'Enable selected facilities?' : 'Disable selected facilities?',
                    text: `${ids.length} facilities will be updated.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, update them'
                }).then(result => {
                    if (!result.isConfirmed) return;
                    $.post(@json(route('admin.facilities.batch-status')), {
                        _token: @json(csrf_token()), ids, is_active: isActive
                    }).done(response => {
                        toastr.success(response.message, 'Success');
                        table.ajax.reload(null, false);
                    }).fail(() => toastr.error('The selected facilities could not be updated.', 'Error'));
                });
            });

            $('.btn-batch-clear-sort').on('click', function () {
                const ids = selectedIds();
                Swal.fire({
                    title: 'Reset sort order?',
                    text: `${ids.length} facilities will be reset to 0.`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, reset them'
                }).then(result => {
                    if (!result.isConfirmed) return;
                    $.post(@json(route('admin.facilities.batch-clear-sort')), {
                        _token: @json(csrf_token()), ids
                    }).done(response => {
                        toastr.success(response.message, 'Success');
                        table.ajax.reload(null, false);
                    }).fail(() => toastr.error('The sort order could not be reset.', 'Error'));
                });
            });

            let originalSortOrder;
            $('#facilities-table').on('focus', '.input-sort-order', function () {
                originalSortOrder = this.value;
            }).on('keydown', '.input-sort-order', function (event) {
                if (event.key === 'Enter') {
                    event.preventDefault();
                    this.blur();
                }
            }).on('blur', '.input-sort-order', function () {
                const input = $(this);
                const value = input.val();
                if (value === '' || Number.isNaN(Number(value)) || Number(value) < 0) {
                    toastr.error('Enter a sort order of 0 or higher.', 'Error');
                    input.val(originalSortOrder);
                    return;
                }
                if (value === originalSortOrder) return;

                const url = @json(route('admin.facilities.update-sort', ':id')).replace(':id', this.dataset.id);
                $.post(url, {
                    _token: @json(csrf_token()), _method: 'PUT', sort_order: value
                }).done(response => {
                    originalSortOrder = value;
                    toastr.success(response.message, 'Success');
                }).fail(() => {
                    input.val(originalSortOrder);
                    toastr.error('The sort order could not be updated.', 'Error');
                });
            });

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
                    $.post(url, { _token: @json(csrf_token()), _method: 'DELETE' })
                        .done(response => {
                            toastr.success(response.message, 'Success');
                            table.ajax.reload(null, false);
                        })
                        .fail(() => toastr.error('The facility could not be deleted.', 'Error'));
                });
            });
        });
    </script>
@endpush
