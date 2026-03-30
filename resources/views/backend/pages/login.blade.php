<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />
        <meta name="description" content="Login Page" />
        <meta name="author" content="Admin" />

        <title>Admin - Login</title>

        <!-- Bootstrap CSS -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
        />
        <!-- FontAwesome Icons -->
        <link
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
            rel="stylesheet"
        />
        <style>
            body {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .card {
                border: none;
                border-radius: 10px;
                box-shadow: 0px 5px 15px rgba(0, 0, 0, 0.1);
            }
            .btn-primary,
            .btn-outline-dark {
                transition: all 0.3s ease-in-out;
            }
            .btn-dark:hover,
            .btn-primary:hover{
                transform: scale(1.05);
                box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.15);
            }
            .form-control:focus {
                box-shadow: 0px 0px 5px rgba(98, 84, 243, 0.5);
            }
            .input-group-text {
                cursor: pointer;
            }
        </style>
    </head>

    <body>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-5">
                    <div class="card shadow-lg mt-5">
                        <div class="card-body p-4">
                            @if(session('error'))
                            <div class="alert alert-danger text-center">
                                {{ session('error') }}
                            </div>
                            @endif

                            <div class="text-center mb-4">
                                <h1 class="h4 text-gray-900">Welcome Back!</h1>
                                <p class="text-muted">Please login to continue</p>
                            </div>

                            <form action="{{route('postLogin')}}" method="post">
                                @csrf
                                <div class="mb-3">
                                    <label for="InputEmail" class="form-label">
                                        Email Address
                                    </label>
                                    <input
                                        type="email"
                                        name="email"
                                        class="form-control"
                                        id="InputEmail"
                                        placeholder="Enter Email Address..."
                                    />
                                    @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="InputPassword" class="form-label">
                                        Password
                                    </label>
                                    <div class="input-group">
                                        <input
                                            type="password"
                                            name="password"
                                            class="form-control"
                                            id="InputPassword"
                                            placeholder="Password"
                                        />
                                        <span
                                            class="input-group-text"
                                            id="togglePassword"
                                        >
                                            <i class="fas fa-eye"></i>
                                        </span>
                                    </div>
                                    @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                                <button
                                    type="submit"
                                    class="btn btn-primary w-100 py-2"
                                >
                                    Login <i class="fas fa-sign-in-alt"></i>
                                </button>
                                <hr />
                                <div class="text-center">
                                    <p class="text-muted">Or login with</p>
                                </div>
                                <div class="d-flex gap-3">
                                    <a href="#" class="btn btn-outline-dark w-50">
                                        <i class="fab fa-google"></i> Google
                                    </a>
                                    <a href="#" class="btn btn-outline-dark w-50">
                                        <i class="fab fa-facebook-f"></i> Facebook
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

        <script>
            $(document).on('click', '#togglePassword', function () {
                const passwordField = $('#InputPassword');
                const icon = $(this).find('i');
                const type =
                    passwordField.attr('type') === 'password'
                        ? 'text'
                        : 'password';
                passwordField.attr('type', type);
                icon.toggleClass('fa-eye fa-eye-slash');
            });
        </script>
    </body>
</html>
