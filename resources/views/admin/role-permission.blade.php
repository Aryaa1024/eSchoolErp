@extends('admin.layout.master')

@section('page-content')
    <div class="container-fluid">

        <!-- Header -->
        <div class="row mt-4 align-items-center justify-content-between">
            <div class="col-auto">
                <h4 class="h4 mb-2">Role & Permissions</h4>
            </div>

            <div class="col-auto">
                @can('roles.create')
                    <button id="addRoleBtn" class="btn btn-sm btn-outline-success">
                        <i class="bi bi-plus"></i> Add New
                    </button>
                @endcan
            </div>
        </div>

        <!-- Table -->
        <div class="row mt-4">
            <div class="col-12 table-responsive">
                <table id="rolesTable" class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Role Name</th>
                            <th>Permissions</th>
                            <th>Created</th>
                            <th>Updated</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>

    </div>

    <!-- MODAL -->
    <div class="modal fade" id="roleModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 id="formTitle">Create Role</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <form id="roleForm">
                        @csrf
                        <input type="hidden" id="role_id">

                        <!-- Name -->
                        <div class="mb-3">
                            <label class="fw-semibold">Role Name</label>
                            <input type="text" id="name" name="name" class="form-control">
                        </div>

                        <!-- Permissions -->
                        <div class="row">
                            @foreach ($permissions as $module => $modulePermissions)
                                <div class="col-md-4 mb-4">
                                    <div class="border rounded p-2 h-100">

                                        <div class="d-flex justify-content-between">
                                            <h6 class="text-primary mb-0">{{ ucfirst($module) }}</h6>
                                            <input type="checkbox" class="select-all" data-module="{{ $module }}">
                                        </div>

                                        <hr>

                                        @foreach ($modulePermissions as $permission)
                                            <div class="form-check">
                                                <input
                                                    class="form-check-input permission-checkbox module-{{ $module }}"
                                                    type="checkbox" value="{{ $permission->name }}">
                                                <label>{{ $permission->name }}</label>
                                            </div>
                                        @endforeach

                                    </div>
                                </div>
                            @endforeach
                        </div>

                    </form>

                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button id="saveRoleBtn" class="btn btn-success btn-sm">Save</button>
                </div>

            </div>
        </div>
    </div>
@endsection


@push('page-script')
    <script>
        $(document).ready(function() {

            // ================= DATATABLE =================
            let table = $('#rolesTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('roles.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        orderable: false,
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'permissions'
                    },
                    {
                        data: 'created_at'
                    },
                    {
                        data: 'updated_at'
                    },
                    {
                        data: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });

            // ================= VALIDATOR =================
            let validator = $('#roleForm').validate({
                rules: {
                    name: {
                        required: true,
                        minlength: 2
                    }
                },
                messages: {
                    name: {
                        required: "Role name is required",
                        minlength: "Minimum 2 characters required"
                    }
                },
                errorElement: 'small',
                errorClass: 'text-danger',
                highlight: el => $(el).addClass('is-invalid'),
                unhighlight: el => $(el).removeClass('is-invalid'),
                errorPlacement: (error, el) => error.insertAfter(el)
            });

            // ================= RESET FORM =================
            function resetForm() {
                $('#roleForm')[0].reset();
                $('#role_id').val('');

                validator.resetForm();
                $('.form-control').removeClass('is-invalid');
                $('.text-danger').remove();

                $('.permission-checkbox').prop('checked', false);
                $('.select-all').prop('checked', false).prop('indeterminate', false);
            }

            // ================= SYNC CHECKBOX =================
            function syncModuleCheckboxes() {
                $('.select-all').each(function() {
                    let module = $(this).data('module');
                    let total = $('.module-' + module).length;
                    let checked = $('.module-' + module + ':checked').length;

                    if (checked === 0) {
                        $(this).prop('checked', false).prop('indeterminate', false);
                    } else if (checked === total) {
                        $(this).prop('checked', true).prop('indeterminate', false);
                    } else {
                        $(this).prop('checked', false).prop('indeterminate', true);
                    }
                });
            }

            // ================= CREATE =================
            $('#addRoleBtn').click(function() {
                resetForm();
                $('#formTitle').text('Create Role');
                $('#roleModal').modal('show');
            });

            // ================= SELECT ALL =================
            $(document).on('change', '.select-all', function() {
                let module = $(this).data('module');
                $('.module-' + module).prop('checked', this.checked);
                $(this).prop('indeterminate', false);
            });

            $(document).on('change', '.permission-checkbox', function() {
                syncModuleCheckboxes();
            });

            // ================= SAVE =================
            $('#saveRoleBtn').click(function() {

                if (!$('#roleForm').valid()) return;

                $('.text-danger').remove();
                $('.form-control').removeClass('is-invalid');

                let permissions = [];
                $('.permission-checkbox:checked').each(function() {
                    permissions.push($(this).val());
                });

                let id = $('#role_id').val();
                let url = id ?
                    '{{ route('roles.update', ':id') }}'.replace(':id', id) :
                    '{{ route('roles.store') }}';

                $('#saveRoleBtn').prop('disabled', true);

                $.ajax({
                    url: url,
                    type: id ? 'PUT' : 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        name: $('#name').val(),
                        permissions: permissions
                    },
                    success: function() {
                        $('#roleModal').modal('hide');
                        table.ajax.reload();
                    },
                    error: function(xhr) {

                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            $.each(errors, function(key, val) {
                                let input = $('#' + key);

                                input.addClass('is-invalid');

                                if (input.next('small').length === 0) {
                                    input.after(
                                        `<small class="text-danger">${val[0]}</small>`
                                    );
                                }
                            });

                        } else {
                            alert(xhr.responseJSON?.message || 'Error');
                        }
                    },
                    complete: function() {
                        $('#saveRoleBtn').prop('disabled', false);
                    }
                });
            });

            // ================= EDIT =================
            $(document).on('click', '.editRole', function() {

                let id = $(this).data('id');

                $.get('{{ route('roles.edit', ':id') }}'.replace(':id', id), function(res) {

                    resetForm();

                    $('#formTitle').text('Update Role');
                    $('#role_id').val(res.role.id);
                    $('#name').val(res.role.name);

                    res.role.permissions.forEach(p => {
                        $(`.permission-checkbox[value="${p.name}"]`).prop('checked', true);
                    });

                    syncModuleCheckboxes();

                    $('#roleModal').modal('show');
                });
            });

            // ================= DELETE =================
            $(document).on('click', '.deleteRole', function() {

                let id = $(this).data('id');

                if (confirm('Delete this role?')) {
                    $.ajax({
                        url: '{{ route('roles.destroy', ':id') }}'.replace(':id', id),
                        type: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function() {
                            table.ajax.reload();
                        }
                    });
                }
            });

        });
    </script>
@endpush
