<div class="text-center mb-4">
    <h3 class="address-title mb-2">{{ $title ?? "Form Title" }}</h3>
</div>
<form id="modalForm" class="row g-3" action="{{ $actionRoute }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method($actionMethod)
    <div class="col-md-6">
        @include('admin.partials.selects.select-field', [
        'name' => 'country_id',
        'value' => isset($item) ? $item->country_id : '',
        'label' => 'Country',
        'required' => true,
        'options' => $countries
        ])
    </div>
    <div class="col-md-6">
        @include('admin.partials.selects.select-field', [
        'name' => 'city_id',
        'value' => isset($item) ? $item->city_id : '',
        'label' => 'City',
        'required' => true,
        'options' => $cities
        ])
    </div>
    <div class="col-12 col-md-12">
        @include('admin.partials.inputs.input-field', [
        'name' => 'name',
        'value' => isset($item) ? $item->name : '',
        'label' => 'Name',
        'required' => true
        ])
    </div>
    <div class="col-12 col-md-12">
        @include('admin.partials.inputs.input-field', [
        'name' => 'phone',
        'value' => isset($item) ? $item->phone : '',
        'label' => 'Phone',
        'required' => true
        ])
    </div>
    <div class="col-12 col-md-6">
        @include('admin.partials.inputs.input-field', [
        'name' => 'email',
        'value' => isset($item) ? $item?->email : '',
        'label' => 'Email',
        'required' => true,
        'type' => 'email'
        ])
    </div>
    <div class="col-12 col-md-6">
        @include('admin.partials.inputs.input-field', [
        'name' => 'password',
        'value' => '',
        'label' => 'Password',
        'required' => !isset($item),
        'type' => 'password'
        ])
    </div>
    <div class="col-12 col-md-6">
        @include('admin.partials.selects.select-field', [
        'name' => 'promoted',
        'value' => isset($item) && $item->freelancerDetail ? $item->freelancerDetail->promoted : '',
        'label' => 'Promoted Status',
        'required' => true,
        'options' => [
        'Promoted' => 'Promoted',
        'Not Promoted' => 'Not Promoted'
        ]
        ])
    </div>
    <div class="col-12 col-md-6">
        @include('admin.partials.inputs.input-field', [
        'name' => 'profile_picture',
        'value' => isset($item) ? $item->profile_picture_url : '',
        'label' => 'Profile Picture',
        'required' => !isset($item),
        'type' => 'file',
        'isPicture' => true
        ])
        <div class="form-text text-muted">
            <small>
                <i class="ti ti-info-circle me-1"></i>
                Upload a square image (1:1 aspect ratio). Maximum file size: 1MB. Supported formats: JPG, PNG.
            </small>
        </div>
    </div>
    <div class="col-12 text-center">
        <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
        <button
            type="reset"
            class="btn btn-label-secondary"
            data-bs-dismiss="modal"
            aria-label="Close">
            Cancel
        </button>
    </div>
</form>