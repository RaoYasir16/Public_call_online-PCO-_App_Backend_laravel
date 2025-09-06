@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <span class="avatar-initial rounded bg-label-primary">
                                <i class="ti ti-building"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Business Settings</h5>
                            <small class="text-muted">Configure your company information and branding</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form class="row g-4" action="{{ route('admin.system-settings.business') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @foreach(\App\Enums\SystemSettingEnum::businessSettings() as $case)
                    @if($case == \App\Enums\SystemSettingEnum::COMPANY_LOGO)
                        <div class="col-md-6">
                            <div class="card border border-primary">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="ti ti-photo me-2 text-primary"></i>
                                        <h6 class="mb-0 fw-semibold">Company Logo</h6>
                                    </div>
                                    @include('admin.partials.inputs.input-field', [
                                        'name' => $case->value,
                                        'value' => $businessSettings->where('key', $case)->first()?->company_logo_url,
                                        'label' => $case->label() . " (1:1 Square Image)",
                                        'type' => "file"
                                    ])
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6"></div>
                    @elseif($case == \App\Enums\SystemSettingEnum::COMPANY_ADDRESS)
                        <div class="col-md-6">
                            <div class="card border border-info">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <i class="ti ti-map-pin me-2 text-info"></i>
                                        <h6 class="mb-0 fw-semibold">Company Address</h6>
                                    </div>
                                    @include('admin.partials.textarea.textarea-field', [
                                        'name' => $case->value,
                                        'value' => $businessSettings->where('key', $case)->first()?->value,
                                        'label' => $case->label(),
                                        'required' => true,
                                    ])
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="col-md-6">
                            <div class="card border border-success">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        @if($case == \App\Enums\SystemSettingEnum::COMPANY_NAME)
                                            <i class="ti ti-building me-2 text-success"></i>
                                        @elseif($case == \App\Enums\SystemSettingEnum::COMPANY_EMAIL)
                                            <i class="ti ti-mail me-2 text-success"></i>
                                        @elseif($case == \App\Enums\SystemSettingEnum::COMPANY_PHONE)
                                            <i class="ti ti-phone me-2 text-success"></i>
                                        @elseif($case == \App\Enums\SystemSettingEnum::COMPANY_WHATSAPP)
                                            <i class="ti ti-brand-whatsapp me-2 text-success"></i>
                                        @endif
                                        <h6 class="mb-0 fw-semibold">{{ $case->label() }}</h6>
                                    </div>
                                    @include('admin.partials.inputs.input-field', [
                                        'name' => $case->value,
                                        'value' => $businessSettings->where('key', $case)->first()?->value,
                                        'label' => $case->label(),
                                        'required' => true,
                                        'type' => ($case == \App\Enums\SystemSettingEnum::COMPANY_EMAIL) ? 'email' : 'text'
                                    ])
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
                
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-2"></i>Save Business Settings
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
@push('pageCss')

@endpush
@push('pageJs')

@endpush
