<div class="card">
    <div class="card-body">
        <div class="text-center">
            <img src="<?= env('app.LogoPath') ?>" width="100px" alt="Voyagers Beat">
            <hr>
            <h4 class="fw-bold">Sign in to your Account</h4>
        </div>


        <nav>
            <div class="nav nav-pills flex-column flex-sm-row mb-2" id="nav-tab" role="tablist">
                <button class="flex-sm-fill text-sm-center nav-link" id="nav-email-tab" data-bs-toggle="tab" data-bs-target="#nav-email-login" type="button" role="tab" aria-controls="nav-home" aria-selected="true">Email Login</button>
                <button class="flex-sm-fill text-sm-center nav-link active" id="nav-otp-tab" data-bs-toggle="tab" data-bs-target="#nav-otp-login" type="button" role="tab" aria-controls="nav-home" aria-selected="true">OTP Login</button>
            </div>
        </nav>
        <div class="tab-content" id="nav-tabContent">
            <div class="tab-pane fade" id="nav-email-login" role="tabpanel" aria-labelledby="nav-email-login" tabindex="0">
                <form action="/login-validation" method="post" id="login-form"
                    data-loader
                    data-loader-title="Logging into Account"
                    data-loader-steps="Validating your details...|Checking Your Password...|Checking your Status... |Almost done...">

                    <input type="hidden" name="redirect_url" value="<?= current_url() ?>">
                    <div class="form-floating">
                        <input type="email" class="form-control" id="email" name="email" placeholder="name@example.com"
                            required>
                        <label for="email">Email address</label>
                    </div>

                    <div class="d-flex">
                        <div class="form-floating flex-fill">
                            <input type="password" class="form-control" id="password" placeholder="Password"
                                name="password" required>
                            <label for="password">Password</label>
                        </div>
                        <button class="btn btn-light grid-center" onclick="togglePass()"><i class='bx bx-show'></i> </button>
                    </div>
                </form>
                <div>
                    <div class=" d-flex justify-content-between">
                        <div>
                            <!-- <a href="/signup" class="btn btn-dark  btn-sm">Sign Up</a>
            <a href="/forgot_password_form" class="btn btn-outline-dark  btn-sm">Forgot Password ?</a> -->
                        </div>
                        <div>
                            <button type="submit" class="btn btn-success btn-sm" form="login-form">Sign In</button>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <p class="m-0">Dont have an account ? <a class="text-decoration-none" href="/signup">Signup</a></p>
                        <p><a href="/forgot_password_form" class="text-decoration-none">Forgot your Password ? </a></p>
                    </div>
                </div>
            </div>
            <div class="tab-pane fade show active" id="nav-otp-login" role="tabpanel" aria-labelledby="nav-otp-login" tabindex="0">
                <form method="post" id="login-form">

                    <div class="input-group mb-3">
                        <select class="form-select custom-select" aria-label="Default select example">
                            <button>
                                <selectedcontent></selectedcontent>
                            </button>
                            <option value="91"><img src="/assets/flags/in.svg" width="20px">India</option>
                            <option value="2">Two</option>
                            <option value="3">Three</option>
                        </select>

                        <input
                            type="text"
                            class="form-control"
                            inputmode="numeric"
                            pattern="\d{10}"
                            maxlength="10"
                            placeholder="Whatsapp Number"
                            name="mobile"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                            required />
                        <button class="btn btn-outline-whatsapp" type="button" id="button-addon2"><i class='bx bxl-whatsapp'></i> Send OTP</button>
                    </div>
                </form>
            </div>
        </div>


        <!-- <hr>

                <div class="grid-center">
                    <div id="g_id_onload"
                        data-client_id="1010170602006-kb84cpoucj3kqkeanl4v38bf31gp80f1.apps.googleusercontent.com"
                        data-context="signin" data-ux_mode="popup" data-login_uri="<?= env('app.baseURL') ?>/login"
                        data-auto_prompt="false">
                    </div>
                    <div class="g_id_signin" data-type="standard" data-shape="rectangular" data-theme="outline"
                        data-text="signin_with" data-size="large" data-logo_alignment="left">
                    </div>
                </div> -->
    </div>
    <div class="card-footer">

    </div>


</div>