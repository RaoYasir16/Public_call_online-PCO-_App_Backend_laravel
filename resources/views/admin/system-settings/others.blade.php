@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-uppercase">
                            Other Settings
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card p-3">
        <form class="row g-3" action="{{ route('admin.system-settings.others') }}" method="POST"
              enctype="multipart/form-data">
            @csrf
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Time Settings</h5>
                    </div>
                    <div class="card-body">
                        @include('admin.partials.selects.select-field', [
                           'name' => \App\Enums\SystemSettingEnum::TIME_FORMAT->value,
                           'label' => \App\Enums\SystemSettingEnum::TIME_FORMAT->label(),
                           'required' => true,
                           'options' => ['12' => '12 Hours', '24' => '24 Hours'],
                           'value' => $otherSettings->where('key', \App\Enums\SystemSettingEnum::TIME_FORMAT)->first()?->value
                       ])
                    </div>
                </div>
            </div>
            <div class="col-md-12 d-flex justify-content-end">
                <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
            </div>
        </form>
    </div>
@endsection
