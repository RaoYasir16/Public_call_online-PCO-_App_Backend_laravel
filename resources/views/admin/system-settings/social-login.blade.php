@extends('admin.layouts.app')
@push('pageCss')
@endpush
@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <span class="avatar-initial rounded bg-label-warning">
                                <i class="ti ti-login"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Social Login Settings</h5>
                            <small class="text-muted">Configure third-party authentication providers</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form class="row g-4" action="{{ route('admin.system-settings.social-login') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                {{-- Apple Login Settings --}}
                <div class="col-md-6">
                    @php($appleLoginConfig = json_decode($socialLoginSettings->where('key', \App\Enums\SystemSettingEnum::APPLE_LOGIN_CONFIG)->first()?->value))
                    <div class="card border border-dark">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-brand-apple me-2 text-dark"></i>
                                <h6 class="mb-0 fw-semibold">Apple Login Settings</h6>
                            </div>
                            @include('admin.partials.switches.success-switch', [
                               'name' => "apple_status",
                               'checked' => $appleLoginConfig->status ?? false,
                           ])
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    @include('admin.partials.inputs.input-field', [
                                        'name' => "apple_client_id",
                                        'value' => $appleLoginConfig->client_id ?? "XXXXX",
                                        'label' => "Client ID",
                                        'required' => true,
                                    ])
                                </div>
                                <div class="col-md-6">
                                    @include('admin.partials.inputs.input-field', [
                                        'name' => "apple_team_id",
                                        'value' => $appleLoginConfig->team_id ?? "XXXXX",
                                        'label' => "Team ID",
                                        'required' => true,
                                    ])
                                </div>
                                <div class="col-md-6">
                                    @include('admin.partials.inputs.input-field', [
                                        'name' => "apple_key",
                                        'value' => $appleLoginConfig->key ?? "XXXXX",
                                        'label' => "Key ID",
                                        'required' => true,
                                    ])
                                </div>
                                <div class="col-md-6">
                                    @include('admin.partials.inputs.input-field', [
                                        'name' => "apple_service_file",
                                        'value' => \Illuminate\Support\Facades\Storage::disk('public')->url($appleLoginConfig->service_file ?? "") ?? "XXXXX",
                                        'label' => "Service File",
                                        'type' => 'file',
                                        'isPicture' => false
                                    ])
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                {{-- Google Login Settings --}}
                <div class="col-md-6">
                    @php($googleLoginConfig = json_decode($socialLoginSettings->where('key', \App\Enums\SystemSettingEnum::GOOGLE_LOGIN_CONFIG)->first()?->value))
                    <div class="card border border-info">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-brand-google me-2 text-info"></i>
                                <h6 class="mb-0 fw-semibold">Google Login Settings</h6>
                            </div>
                            @include('admin.partials.switches.success-switch', [
                                'name' => "google_status",
                                'checked' => $googleLoginConfig->status ?? false,
                            ])
                        </div>
                        <div class="card-body p-4">
                            <div class="text-center py-4">
                                <i class="ti ti-info-circle text-muted mb-2" style="font-size: 2rem;"></i>
                                <p class="text-muted mb-0">Google OAuth configuration is handled automatically through environment variables.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-2"></i>Save Social Login Settings
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('pageJs')
@endpush
