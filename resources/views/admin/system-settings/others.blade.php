@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <div class="avatar avatar-sm me-3">
                            <span class="avatar-initial rounded bg-label-secondary">
                                <i class="ti ti-settings"></i>
                            </span>
                        </div>
                        <div>
                            <h5 class="card-title mb-0">Other Settings</h5>
                            <small class="text-muted">Configure additional system preferences</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card">
        <div class="card-body">
            <form class="row g-4" action="{{ route('admin.system-settings.others') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="col-md-6">
                    <div class="card border border-primary">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <i class="ti ti-clock me-2 text-primary"></i>
                                <h6 class="mb-0 fw-semibold">Time Format Settings</h6>
                            </div>
                            @include('admin.partials.selects.select-field', [
                               'name' => \App\Enums\SystemSettingEnum::TIME_FORMAT->value,
                               'label' => \App\Enums\SystemSettingEnum::TIME_FORMAT->label(),
                               'required' => true,
                               'options' => ['12' => '12 Hour Format (AM/PM)', '24' => '24 Hour Format'],
                               'value' => $otherSettings->where('key', \App\Enums\SystemSettingEnum::TIME_FORMAT)->first()?->value
                           ])
                        </div>
                    </div>
                </div>
                
                <div class="col-12">
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-2"></i>Save Other Settings
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
