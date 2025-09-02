@extends('admin.layouts.app')

@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-uppercase">
                            Activities
                        </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card p-3">
        <div class="card-body">
            {{ $dataTable->table() }}
        </div>
    </div>

    <!-- Activity Details Modal -->
    <div class="modal fade" id="activityDetailsModal" tabindex="-1" aria-hidden="true" data-backdrop="static"
         data-keyboard="false">
        <div class="modal-dialog modal-lg modal-dialog-centered modal-simple">
            <div class="modal-content p-3 p-md-5">
                <div class="modal-header">
                    <h5 class="modal-title">Activity Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="activityDetailsContent">
                        <!-- Content will be loaded here -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ Activity Details Modal -->
@endsection
@push('pageJs')
    {{ $dataTable->scripts() }}

    <script type="text/javascript">
        $(document).ready(() => {
            // Handle view details button click
            $(document).on('click', '.view-details', function() {
                const activityId = $(this).data('activity-id');
                showActivityDetails(activityId);
            });
        });

        async function showActivityDetails(activityId) {
            try {
                // Show loading state
                Swal.fire({
                    title: 'Loading...',
                    text: 'Fetching activity details',
                    allowOutsideClick: false,
                    showConfirmButton: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Make AJAX request
                const response = await fetch(`{{ route('admin.activities.show', '') }}/${activityId}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                if (!response.ok) {
                    throw new Error('Failed to fetch activity details');
                }

                const result = await response.json();
                const activity = result.data;

                // Close loading and show details
                Swal.close();

                // Show detailed modal
                Swal.fire({
                    title: 'Activity Details',
                    html: generateActivityDetailsHTML(activity),
                    width: '80%',
                    showConfirmButton: true,
                    showCancelButton: false,
                    showCloseButton: true,
                    confirmButtonText: 'Close',
                    customClass: {
                        confirmButton: 'btn btn-primary',
                        popup: 'activity-details-modal'
                    }
                });

            } catch (error) {
                console.error('Error loading activity details:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'Failed to load activity details. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK',
                    customClass: {
                        confirmButton: 'btn btn-primary'
                    }
                });
            }
        }

        function generateActivityDetailsHTML(activity) {
            const changesHTML = activity.changes.length > 0 
                ? activity.changes.map(change => `
                    <div class="change-item mb-3 p-2 border rounded">
                        <div class="fw-bold text-primary mb-1">${change.field.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase())}</div>
                        <div class="row">
                            <div class="col-6">
                                <small class="text-muted">Before:</small><br>
                                <span class="text-danger">${change.formatted_old}</span>
                            </div>
                            <div class="col-6">
                                <small class="text-muted">After:</small><br>
                                <span class="text-success">${change.formatted_new}</span>
                            </div>
                        </div>
                    </div>
                `).join('')
                : '<div class="text-muted"><i class="ti ti-info-circle me-1"></i>No field changes recorded</div>';

            return `
                <div class="activity-details text-start">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">
                                        <i class="ti ti-info-circle me-2"></i>
                                        Activity Information
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>ID:</strong></div>
                                        <div class="col-8">${activity.id}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>Event:</strong></div>
                                        <div class="col-8">
                                            <span class="badge badge-${activity.event === 'created' ? 'success' : (activity.event === 'updated' ? 'warning' : 'danger')}">
                                                ${activity.event.charAt(0).toUpperCase() + activity.event.slice(1)}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>Description:</strong></div>
                                        <div class="col-8">${activity.description}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>Date & Time:</strong></div>
                                        <div class="col-8">${activity.created_at}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">
                                        <i class="ti ti-user me-2"></i>
                                        Performed By
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>Name:</strong></div>
                                        <div class="col-8">${activity.causer.name}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>Type:</strong></div>
                                        <div class="col-8">${activity.causer.type}</div>
                                    </div>
                                    ${activity.causer.id ? `
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>ID:</strong></div>
                                        <div class="col-8">${activity.causer.id}</div>
                                    </div>
                                    ` : ''}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">
                                        <i class="ti ti-target me-2"></i>
                                        Affected Entity
                                    </h6>
                                </div>
                                <div class="card-body">
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>Name:</strong></div>
                                        <div class="col-8">${activity.subject.name}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>Type:</strong></div>
                                        <div class="col-8">${activity.subject.type}</div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-4"><strong>ID:</strong></div>
                                        <div class="col-8">${activity.subject.id}</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="card-title mb-0">
                                        <i class="ti ti-edit me-2"></i>
                                        Changes Made
                                    </h6>
                                </div>
                                <div class="card-body">
                                    ${changesHTML}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
    </script>
@endpush
