@extends('admin.layouts.app')
@push('pageCss')
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/libs/quill/typography.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/libs/quill/katex.css') }}"/>
    <link rel="stylesheet" href="{{ asset('assets/admin/vendor/libs/quill/editor.css') }}"/>
@endpush
@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <span class="avatar-initial rounded bg-label-secondary">
                                <i class="ti ti-device-mobile"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Apps Settings</h5>
                            <small class="text-muted">Configure mobile app settings and maintenance mode</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form class="row g-4" action="{{ route('admin.system-settings.apps') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                {{-- Maintenance Mode --}}
                <div class="col-12">
                    <div class="card border border-danger">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-tools me-2 text-danger"></i>
                                <div>
                                    <h6 class="mb-0 fw-semibold">Maintenance Mode</h6>
                                    <small class="text-muted">Apps will stop working with maintenance message</small>
                                </div>
                            </div>
                            @include('admin.partials.switches.success-switch', [
                                'name' => \App\Enums\SystemSettingEnum::MAINTENANCE_MODE->value,
                                'checked' => $appsSettings->where('key', \App\Enums\SystemSettingEnum::MAINTENANCE_MODE)->first()?->value ?? false,
                            ])
                        </div>
                    </div>
                </div>
                
                {{-- App Store Settings --}}
                <div class="col-md-6">
                    @php($appStoreSettings = json_decode($appsSettings->where('key', \App\Enums\SystemSettingEnum::APP_STORE_CONFIG)->first()?->value))
                    <div class="card border border-primary">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-brand-apple me-2 text-primary"></i>
                                <h6 class="mb-0 fw-semibold">App Store Settings</h6>
                            </div>
                            @include('admin.partials.switches.success-switch', [
                                'name' => "app_store_status",
                                'checked' => $appStoreSettings->status ?? false,
                            ])
                        </div>
                        <div class="card-body p-4">
                            @include('admin.partials.inputs.input-field', [
                                'name' => "app_store_min_version",
                                'value' => $appStoreSettings->min_version ?? "0.0.0",
                                'label' => "Minimum Version",
                                'required' => true,
                            ])
                            @include('admin.partials.inputs.input-field', [
                                'name' => "app_store_link",
                                'value' => $appStoreSettings->link ?? "https://apps.apple.com",
                                'label' => "App Store Link",
                                'required' => true,
                            ])
                        </div>
                    </div>
                </div>
                
                {{-- Play Store Settings --}}
                <div class="col-md-6">
                    @php($playStoreSettings = json_decode($appsSettings->where('key', \App\Enums\SystemSettingEnum::PLAY_STORE_CONFIG)->first()?->value))
                    <div class="card border border-success">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <i class="ti ti-brand-android me-2 text-success"></i>
                                <h6 class="mb-0 fw-semibold">Play Store Settings</h6>
                            </div>
                            @include('admin.partials.switches.success-switch', [
                               'name' => "play_store_status",
                               'checked' => $playStoreSettings->status ?? false,
                           ])
                        </div>
                        <div class="card-body p-4">
                            @include('admin.partials.inputs.input-field', [
                                'name' => "play_store_min_version",
                                'value' => $playStoreSettings->min_version ?? "0.0.0",
                                'label' => "Minimum Version",
                                'required' => true,
                            ])
                            @include('admin.partials.inputs.input-field', [
                                'name' => "play_store_link",
                                'value' => $playStoreSettings->link ?? "https://play.google.com/store",
                                'label' => "Play Store Link",
                                'required' => true,
                            ])
                        </div>
                    </div>
                </div>
                
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-2"></i>Save Apps Settings
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('pageJs')
    <script src="{{ asset('assets/admin/vendor/libs/quill/katex.js') }}"></script>
    <script src="{{ asset('assets/admin/vendor/libs/quill/quill.js') }}"></script>
@endpush
