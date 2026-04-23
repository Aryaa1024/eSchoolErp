<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login -eSchoolERP</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        crossorigin="anonymous">

    <style>
        body {
            background: linear-gradient(135deg, #007bff 0%, #6610f2 100%);
            min-height: 100vh;
        }

        .card {
            border: none;
            border-radius: 0.9rem;
            box-shadow: 0 8px 30px rgba(0, 0, 0, .2);
        }

        .is-invalid+.invalid-feedback,
        .invalid-feedback {
            display: block;
        }

        .brand-title {
            font-weight: 700;
            letter-spacing: 0.08rem;
        }

        #ajax-alert {
            transition: all 0.25s ease-in-out;
        }
    </style>
</head>

<body>
    <div class="container d-flex align-items-center justify-content-center min-vh-100">
        <div class="col-12 col-md-8 col-lg-5">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <h3 class="brand-title">eSchool ERP</h3>
                    <p class="text-muted mb-0">Admin login</p>
                </div>

                <div id="ajax-alert" class="alert d-none" role="alert"></div>

                <form id="login-form" method="POST" action="{{ route('admin.login') }}" novalidate>
                    @csrf
                    <input type="hidden" name="redirect" id="redirect-field" value="">

                    <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" name="email" id="email" class="form-control"
                            value="{{ old('email') }}" required autofocus>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                        <div class="invalid-feedback"></div>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="remember_me" id="remember_me" class="form-check-input"
                            value="1" {{ old('remember_me') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember_me">Remember me</label>
                    </div>

                    <button id="submit-btn" type="submit" class="btn btn-primary w-100">Sign in</button>
                </form>

                <div class="mt-3 text-center">
                    <small class="text-muted">Need help? Contact support.</small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous">
    </script>

    <script>
        $(function() {
            var urlParams = new URLSearchParams(window.location.search);
            var redirectBack = urlParams.get('redirect') || '';
            $('#redirect-field').val(redirectBack);

            var $form = $('#login-form');
            var $alert = $('#ajax-alert');
            var $submitBtn = $('#submit-btn');

            function showAlert(type, message) {
                $alert
                    .removeClass('d-none alert-success alert-danger alert-info')
                    .addClass('alert-' + type)
                    .text(message);
            }

            function clearAlert() {
                $alert
                    .addClass('d-none')
                    .removeClass('alert-success alert-danger alert-info')
                    .text('');
            }

            function resetErrors() {
                $form.find('.is-invalid').removeClass('is-invalid');
                $form.find('.invalid-feedback').text('');
            }
            $form.validate({
                rules: {
                    email: {
                        required: true,
                        email: true
                    },
                    password: {
                        required: true,
                        minlength: 6
                    }
                },
                messages: {
                    email: {
                        required: 'Email is required.',
                        email: 'Enter a valid email address.'
                    },
                    password: {
                        required: 'Password is required.',
                        minlength: 'Use 6+ characters.'
                    }
                },
                errorPlacement: function(error, element) {
                    element.addClass('is-invalid');
                    element.closest('.mb-3').find('.invalid-feedback').text(error.text());
                },
                success: function(label, element) {
                    $(element).removeClass('is-invalid');
                    $(element).closest('.mb-3').find('.invalid-feedback').text('');
                },

                submitHandler: function() {
                    clearAlert();
                    resetErrors();
                    showAlert('info', 'Logging in…');
                    $submitBtn.prop('disabled', true);

                    $.ajax({
                            url: $form.attr('action'),
                            method: 'POST',
                            data: $form.serialize(),
                            dataType: 'json'
                        })
                        .done(function(response) {
                            if (response.status) {
                                showAlert('success', response.message || 'Login successful');
                                setTimeout(function() {
                                    window.location.href = response.redirect_url || '/';
                                }, 700);
                            } else {
                                showAlert('danger', response.message || 'Invalid credentials.');
                            }
                        })
                        .fail(function(xhr) {
                            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON
                                .errors) {
                                var errors = xhr.responseJSON.errors;
                                Object.keys(errors).forEach(function(field) {
                                    var $input = $form.find('[name="' + field + '"]');
                                    $input.addClass('is-invalid');
                                    $input.closest('.mb-3').find('.invalid-feedback').text(
                                        errors[field].join(' '));
                                });
                                showAlert('danger', 'Fix the errors highlighted below.');
                            } else {
                                var msg = (xhr.responseJSON && xhr.responseJSON.message) ?
                                    xhr.responseJSON.message :
                                    'Something went wrong. Please try again.';
                                showAlert('danger', msg);
                            }
                        })
                        .always(function() {
                            $submitBtn.prop('disabled', false);
                        });

                    return false;
                }
            });

        });
    </script>
</body>

</html>
