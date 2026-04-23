@extends('admin.layout.master')

@section('page-content')
    <div class="container-fluid">

        <!-- HEADER -->
        <div class="row mt-4 align-items-center justify-content-between">
            <div class="col-auto">
                <h4 class="h4 mb-2">Change Password</h4>
                <p class="text-muted">Update your account password securely.</p>
            </div>
        </div>

        <!-- FORM -->
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body col-md-6">

                        <form id="changePasswordForm" novalidate>
                            @csrf

                            <!-- Current Password -->
                            <div class="mb-3">
                                <label class="form-label">
                                    Current Password <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="current_password"
                                        name="current_password">
                                    <button class="btn btn-light toggle-password" type="button"
                                        data-target="current_password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- New Password -->
                            <div class="mb-3">
                                <label class="form-label">
                                    New Password <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="new_password" name="new_password">
                                    <button class="btn btn-light toggle-password" type="button" data-target="new_password">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <small class="text-muted">Minimum 8 characters</small>
                            </div>

                            <!-- Confirm Password -->
                            <div class="mb-3">
                                <label class="form-label">
                                    Confirm New Password <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" class="form-control" id="new_password_confirmation"
                                        name="new_password_confirmation">
                                    <button class="btn btn-light toggle-password" type="button"
                                        data-target="new_password_confirmation">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Submit -->
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <span id="submitText">Update Password</span>
                                <span id="loadingSpinner" class="spinner-border spinner-border-sm d-none"></span>
                            </button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@push('page-script')
    <script>
        $(document).ready(function() {

            // 👁️ Toggle password visibility
            $('.toggle-password').click(function() {
                const target = $(this).data('target');
                const input = $('#' + target);
                const icon = $(this).find('i');

                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('bi-eye').addClass('bi-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('bi-eye-slash').addClass('bi-eye');
                }
            });


            // ✅ Validation
            const validator = $('#changePasswordForm').validate({

                rules: {
                    current_password: {
                        required: true
                    },
                    new_password: {
                        required: true,
                        minlength: 8
                    },
                    new_password_confirmation: {
                        required: true,
                        equalTo: '#new_password'
                    }
                },

                messages: {
                    current_password: {
                        required: "Current password is required"
                    },
                    new_password: {
                        required: "New password is required",
                        minlength: "Minimum 8 characters required"
                    },
                    new_password_confirmation: {
                        required: "Please confirm password",
                        equalTo: "Passwords do not match"
                    }
                },

                errorElement: 'div',
                errorClass: 'invalid-feedback',

                highlight: function(element) {
                    $(element).addClass('is-invalid').removeClass('is-valid');
                },

                unhighlight: function(element) {
                    $(element).removeClass('is-invalid').addClass('is-valid');
                },

                errorPlacement: function(error, element) {
                    error.insertAfter(element.closest('.input-group'));
                },

                submitHandler: function(form) {

                    const submitBtn = $('#submitBtn');
                    const submitText = $('#submitText');
                    const loadingSpinner = $('#loadingSpinner');

                    submitBtn.prop('disabled', true);
                    submitText.text('Updating...');
                    loadingSpinner.removeClass('d-none');

                    $.ajax({
                        url: '{{ route('changePassword.update') }}',
                        method: 'POST',
                        data: $(form).serialize(),

                        success: function(response) {
                            if (response.success) {
                                alert(response.message);

                                form.reset();
                                validator.resetForm();
                                $('.form-control').removeClass('is-valid is-invalid');

                            } else {
                                alert(response.message || 'Something went wrong.');
                            }
                        },

                        error: function(xhr) {

                            validator.resetForm();
                            $('.form-control').removeClass('is-invalid');

                            if (xhr.status === 422) {

                                let errors = xhr.responseJSON.errors;
                                let formattedErrors = {};

                                $.each(errors, function(key, val) {
                                    formattedErrors[key] = val[0];
                                });

                                // 🔥 Inject backend errors into validator
                                validator.showErrors(formattedErrors);

                            } else {
                                alert('Something went wrong.');
                            }
                        },

                        complete: function() {
                            submitBtn.prop('disabled', false);
                            submitText.text('Update Password');
                            loadingSpinner.addClass('d-none');
                        }
                    });

                    return false;
                }
            });

        });
    </script>
@endpush
