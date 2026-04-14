<div class="text-center mb-4">
    <h3 class="address-title mb-2">{{ $title ?? "Form Title" }}</h3>
</div>
<form id="modalForm" class="row g-3" action="{{ $actionRoute }}" method="POST">
    @csrf
    @method($actionMethod)
    <div class="col-12 col-md-12">
        @include('admin.partials.inputs.input-field', [
            'name' => 'url',
            'value' => isset($item) ? $item->url : '',
            'label' => 'URL',
            'required' => true
        ])
    </div>
  <div class="col-12 col-md-6">
    <label class="form-label d-block">Is Internal</label>
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" id="is_internal"
               name="is_internal" value="1"
               {{ isset($item) && $item->is_internal ? 'checked' : '' }}>
        <label class="form-check-label" for="is_internal">Yes / No</label>
    </div>
</div>

<div class="col-12 col-md-6">
    <label class="form-label d-block">Status</label>
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" id="status"
               name="status" value="1"
               {{ isset($item) && $item->status ? 'checked' : '' }}>
        <label class="form-check-label" for="status">Active / Inactive</label>
    </div>
</div>

    <div class="col-12 col-md-6">
        @include('admin.partials.inputs.input-field', [
            'name' => 'profile_picture',
            'value' => isset($item) ? $item->profile_picture_url : '',
            'label' => 'Profile Picture (1:1 Square Image)',
            'required' => !isset($item),
            'type' => 'file'
        ])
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
