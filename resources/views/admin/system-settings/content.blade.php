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
                            <span class="avatar-initial rounded bg-label-info">
                                <i class="ti ti-file-text"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Content Settings</h5>
                            <small class="text-muted">Manage website content and legal pages</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form class="row g-4" action="{{ route('admin.system-settings.content') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @foreach(\App\Enums\SystemSettingEnum::contentSettings() as $case)
                    <div class="col-md-4">
                        <div class="card border border-warning">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center mb-3">
                                    @if($case == \App\Enums\SystemSettingEnum::TERMS_AND_CONDITIONS)
                                        <i class="ti ti-file-contract me-2 text-warning"></i>
                                    @elseif($case == \App\Enums\SystemSettingEnum::PRIVACY_POLICY)
                                        <i class="ti ti-shield-check me-2 text-warning"></i>
                                    @elseif($case == \App\Enums\SystemSettingEnum::ABOUT_US)
                                        <i class="ti ti-info-circle me-2 text-warning"></i>
                                    @endif
                                    <h6 class="mb-0 fw-semibold">{{ $case->label() }}</h6>
                                </div>
                                @include('admin.partials.textarea.editor', [
                                   'name' => $case->value,
                                   'value' => $contentSettings->where('key', $case)->first()?->value,
                                   'label' => $case->label(),
                                   'required' => true,
                               ])
                            </div>
                        </div>
                    </div>
                @endforeach
                
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-2"></i>Save Content Settings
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
