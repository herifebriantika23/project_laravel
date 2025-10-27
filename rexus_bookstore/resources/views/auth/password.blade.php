@extends('layouts.auth')

@section('content')
<div id="layoutAuthentication">
    <div id="layoutAuthentication_content">
        <main>
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="d-flex justify-content-center align-items-center mb-3">
                             <img src="assets/brand/logo.png" alt="Logo" width="40" height="40">
                             <span class="fs-5 fw-bold ms-2">Rexus Bookstore</span>
                        </div>
                        <div class="card shadow border-0 rounded-lg my-3">
                            <div class="card-header bg-primary py-2">
                                <h5 class="text-center text-white my-1">Forgot Password</h5>
                            </div>

                            <div class="card-body">
                                <div class="small mb-3 text-muted">
                                    Enter your email address and we will send you a link to reset your password.
                                </div>

                                <form>
                                    @csrf
                                    <div class="form-floating mb-3">
                                        <input class="form-control" id="inputEmail" name="email" type="email" placeholder="name@example.com" required />
                                        <label for="inputEmail">Email address</label>
                                    </div>

                                    <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                        <a class="small" href="/">Return to login</a>
                                        <button class="btn btn-primary" type="submit">Reset Password</button>
                                    </div>
                                </form>
                            </div>

                            <div class="card-footer text-center py-3">
                                <div class="small">
                                    <a href="/register">Need an account? Sign up!</a>
                                </div>
                            </div>
                        </div> 
                    </div>
                </div>
            </div>
        </main>
    </div>
</div>
@endsection
