@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-uppercase">
                            Freelancer Update Requests
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card p-3">
        <div class="card-body">
            <div class="table-responsive">
                {{ $dataTable->table() }}
            </div>
        </div>
    </div>

    <!-- Add New Address Modal -->
    <div class="modal fade" id="modal" tabindex="-1" aria-hidden="true" data-backdrop="static"
         data-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-simple">
            <div class="modal-content p-3 p-md-5">
                <div class="modal-body">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    <div id="modalInnerLoader" class="d-flex justify-content-center">
                        <div class="sk-chase sk-primary">
                            <div class="sk-chase-dot"></div>
                            <div class="sk-chase-dot"></div>
                            <div class="sk-chase-dot"></div>
                            <div class="sk-chase-dot"></div>
                            <div class="sk-chase-dot"></div>
                            <div class="sk-chase-dot"></div>
                        </div>
                    </div>
                    <div id="modalInner">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Add New Address Modal -->
@endsection
@push('pageCss')

@endpush
@push('pageJs')
    {{ $dataTable->scripts() }}

    <script type="text/javascript">
        // routes
        const EDIT_ROUTE = '{{ route('admin.freelancer-update-requests.edit', '_ID_') }}'

        // elements
        const EDIT_BUTTON = '.edit-item'
        const MODAL = '#modal'
        const MODAL_INNER = '#modalInner'
        const MODAL_INNER_LOADER = '#modalInnerLoader'
        const MODAL_FORM = "#modalForm"
        const DATATABLE = '#freelancers-update-request-table'
        const CSRF_TOKEN = '{{ csrf_token() }}'

        $(document).ready(() => {

            // Load Edit form
            $(document).on('click', EDIT_BUTTON, async (event) => {
                $(MODAL_INNER_LOADER).removeClass('d-none')
                $(MODAL_INNER).html('')
                $(MODAL).modal('show')
                const id = $(event.target).closest('tr').attr('id')
                sendRequest(EDIT_ROUTE.replace('_ID_', id), 'GET').then((response) => {
                    $(MODAL_INNER_LOADER).addClass('d-none')
                    $(MODAL_INNER).html(response.data.html)
                    $(DATATABLE).DataTable().ajax.reload();
                })
            })

            // Add/Update record
            $(document).on('submit', MODAL_FORM, async (event) => {
                event.preventDefault();
                const formData = new FormData(event.target);
                const route = $(event.target).attr('action')
                await sendRequest(route, 'POST', formData, $(event.target)).then((response) => {
                    $(MODAL).modal('hide')
                    $(MODAL_INNER).html('')
                    showToast(response.message)
                    $(DATATABLE).DataTable().ajax.reload();
                });
            })
        })
    </script>
@endpush
