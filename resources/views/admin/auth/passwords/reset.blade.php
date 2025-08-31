@extends('admin.layouts.basic')

@section('content')
<div class="container-xxl">
    <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner">
            <!-- Register -->
            <div class="card">
                <div class="card-body">
                    <!-- Logo -->
                    <div class="app-brand justify-content-center">
                        <a href="{{ route('admin.dashboard') }}" class="app-brand-link gap-2">
                            <span class="app-brand-logo demo">
                                <svg width="25" viewBox="0 0 25 42" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                    <defs>
                                        <path d="M13.7918663,0.358365126 L3.39788168,7.44144159 C0.566865006,9.69408886 -0.379795268,12.4788597 0.557900856,15.7960551 C0.68998853,16.2304585 1.09562888,17.7872135 3.12357076,19.2293356 C3.57063306,19.6042689 4.14705036,19.8026774 4.74044927,19.9339024 C5.1488063,20.0128148 5.67569321,20.0506146 6.68569308,20.0506146 C7.70071447,20.0506146 8.72944247,20.0160832 9.85309199,19.9442608 C10.9816989,19.8688132 11.1206154,19.6753816 11.3983002,19.5830354 L19.2163932,15.8340253 C19.5026903,15.7327252 19.7334073,15.5052604 19.8509061,15.2218216 C20.0653592,14.7486089 20.0628279,14.221196 19.8715408,13.7520958 C19.5184618,12.8895917 18.8000782,12.1827139 17.881073,11.9281472 C17.050249,11.7185421 16.0631304,11.602397 15.0000065,11.602397 C14.4480819,11.602397 13.8960819,11.602397 13.0000065,11.602397 C12.2099812,11.602397 11.3120126,11.6061633 10.3269676,11.6114721 C8.91476499,11.6197721 7.48223491,11.6367792 6.05000648,11.6628218 C4.67519139,11.687115 3.34530768,11.7292221 2.05633151,11.7785232 C1.67166522,11.7965493 1.31288101,11.8145612 1.00588277,11.8303691 C0.733744905,11.8462456 0.518038005,11.8517104 0.368185253,11.8507311 C0.154084031,11.8492213 -0.0401452355,11.7352789 -0.0454916533,11.6177368 C-0.0508376774,11.5001955 -0.0453778515,11.4487234 0.0491019567,11.4567472 C0.142377386,11.4647634 0.363813814,11.4608147 0.676346914,11.4533829 C1.13777904,11.4405445 1.72102374,11.3188146 2.43720955,11.1947581 C3.66046008,10.9725883 4.87395036,10.8508204 6.07773908,10.8369863 C6.4846673,10.829909 6.90139249,10.8318593 7.33363753,10.8371587 C7.79200037,10.8428432 8.2428909,10.8544524 8.68907908,10.8699431 C9.13741456,10.8851588 9.5690074,10.9047985 9.98473988,10.9263078 C10.4172664,10.9485659 10.8412664,10.9739645 11.2552664,11.0010033 C11.6682664,11.0276092 12.0002664,11.0452661 12.2502664,11.0510033 L12.2502664,11.0510033 Z"></path>
                                    </defs>
                                    <g id="Page-1" stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <g id="Artboard" transform="translate(-400.000000, -178.000000)">
                                            <g id="Group" transform="translate(375.000000, 142.000000)">
                                                <g id="Group" transform="translate(25.000000, 36.000000)">
                                                    <g id="Group" transform="translate(0.000000, -1.000000)">
                                                        <path id="Path" class="text-primary" d="M0,0 L64,0 L64,64 L0,64 L0,0 Z" style="fill: currentColor"></path>
                                                        <g class="text-primary" transform="translate(8.000000, 28.000000)" fill="#FFFFFF">
                                                            <polygon id="Path-2" points="0 9.31707317 0 0 8.4 0 8.4 28 0 28 0 18.6829268"></polygon>
                                                            <path id="Path-3" d="M23.8536585,0 L47.7134146,0 L47.7134146,5.67157288 L23.8536585,5.67157288 L23.8536585,0 Z M23.8536585,11.9694823 L47.7134146,11.9694823 L47.7134146,17.6410552 L23.8536585,17.6410552 L23.8536585,11.9694823 Z M23.8536585,23.9389646 L47.7134146,23.9389646 L47.7134146,29.6105375 L23.8536585,29.6105375 L23.8536585,23.9389646 Z"></path>
                                                        </g>
                                                    </g>
                                                </g>
                                            </g>
                                        </g>
                                    </g>
                                </svg>
                            </span>
                            <span class="app-brand-text demo text-heading fw-bolder">{{ config('app.name') }}</span>
                        </a>
                    </div>
                    <!-- /Logo -->
                    <h4 class="mb-2">Reset your password 🔒</h4>
                    <p class="mb-4">Enter your new password below</p>

                    <form id="formAuthentication" class="mb-3" action="{{ route('admin.password.update') }}" method="POST">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="text" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Enter your email" value="{{ $email ?? old('email') }}" readonly />
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3 form-password-toggle">
                            <label class="form-label" for="password">New Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                                <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                            </div>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3 form-password-toggle">
                            <label class="form-label" for="password_confirmation">Confirm Password</label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password_confirmation" class="form-control" name="password_confirmation" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" />
                                <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
                            </div>
                        </div>
                        
                        <button class="btn btn-primary d-grid w-100" type="submit" id="submitBtn">
                            <span class="btn-text">Reset Password</span>
                            <span class="btn-loading d-none">
                                <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                Updating...
                            </span>
                        </button>
                    </form>
                    <div class="text-center">
                        <a href="{{ route('admin.login') }}" class="d-flex align-items-center justify-content-center">
                            <i class="ti ti-chevron-left scaleX-n1-rtl me-1"></i>
                            Back to login
                        </a>
                    </div>
                </div>
            </div>
            <!-- /Register -->
        </div>
    </div>
</div>
@endsection

@push('pageJs')
<script>
    // Form submission with loading state
    document.getElementById('formAuthentication').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        const btnText = submitBtn.querySelector('.btn-text');
        const btnLoading = submitBtn.querySelector('.btn-loading');
        
        // Show loading state
        submitBtn.disabled = true;
        btnText.classList.add('d-none');
        btnLoading.classList.remove('d-none');
        
        // Form will submit normally
    });

    // Password visibility toggle
    document.querySelectorAll('.form-password-toggle .input-group-text').forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            const input = this.previousElementSibling;
            const icon = this.querySelector('i');
            
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('ti-eye-off');
                icon.classList.add('ti-eye');
            } else {
                input.type = 'password';
                icon.classList.remove('ti-eye');
                icon.classList.add('ti-eye-off');
            }
        });
    });
</script>
@endpush
