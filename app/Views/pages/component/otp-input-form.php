<div class="card">
    <div class="card-body">
        <div class="text-center">
            <img src="<?= env('app.LogoPath') ?>" width="100px" alt="Voyagers Beat">
            <hr>
            <h4 class="fw-bold">Enter OTP</h4>
        </div>

        <form action="/otp-login-validation" method="post" id="otp-login-form"
            data-loader
            data-loader-title="Logging into Account"
            data-loader-steps="Validating your details...|Checking One Time Password...|Checking your Status... |Almost done...">

            <input
                type="text"
                class="form-control fs-1 text-center mb-1"
                inputmode="numeric"
                pattern="\d{6}"
                maxlength="6"
                placeholder="OTP"
                name="otp"
                oninput="this.value = this.value.replace(/[^0-9]/g, '');"
                required />
            <div class="d-grid">
                <button type="submit" class="btn btn-success btn-lg">Submit Code</button>
            </div>

        </form>
    </div>
    <div class="card-footer">

    </div>


</div>