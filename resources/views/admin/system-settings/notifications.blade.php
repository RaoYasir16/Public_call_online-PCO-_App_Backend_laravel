@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0 text-uppercase">
                            <i class="ti ti-bell me-2"></i>Notification Settings
                        </h5>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-label-primary me-2">
                                <i class="ti ti-settings me-1"></i>System Configuration
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card p-3">
        <form class="row g-3" action="{{ route('admin.system-settings.notifications') }}" method="POST" enctype="multipart/form-data" id="notificationForm">
            @csrf
            @php($firebaseConfig = json_decode($notificationSettings->where('key', \App\Enums\SystemSettingEnum::FIREBASE_CONFIG)->first()?->value))
            
            {{-- Firebase Configuration --}}
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-3">
                                <span class="avatar-initial rounded bg-label-primary">
                                    <i class="ti ti-brand-firebase"></i>
                                </span>
                            </div>
                            <div>
                                <h5 class="card-title mb-0">Firebase Cloud Messaging</h5>
                                <small class="text-muted">Configure Firebase for push notifications</small>
                            </div>
                        </div>
                        @include('admin.partials.switches.success-switch', [
                            'name' => "firebase_status",
                            'checked' => $firebaseConfig->status ?? false,
                        ])
                    </div>

                        <div class="card-body">
                            <!-- File Upload Section -->
                            <div class="mb-4">
                                <label for="firebase_config_file" class="form-label fw-semibold">
                                    <i class="ti ti-upload me-2"></i>Firebase Service Account JSON File
                                </label>
                                
                                <div class="input-group">
                                    <input type="file" 
                                        class="form-control @error('firebase_config_file') is-invalid @enderror" 
                                        id="firebase_config_file" 
                                        name="firebase_config_file" 
                                        accept=".json" />
                                    <label class="input-group-text" for="firebase_config_file">
                                        <i class="ti ti-file-upload"></i>
                                    </label>
                                </div>
                                
                                @error('firebase_config_file')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                                
                                <div class="form-text">
                                    <i class="ti ti-info-circle me-1"></i>
                                    Upload your Firebase service account JSON file (Max size: 2MB)
                                </div>
                            </div>

                            <!-- Current Configuration Display -->
                            @if($firebaseConfig && isset($firebaseConfig->project_id))
                                <div class="alert alert-success border-0">
                                    <div class="d-flex align-items-center justify-content-between mb-4">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3">
                                                <span class="avatar-initial rounded bg-label-success">
                                                    <i class="ti ti-check"></i>
                                                </span>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold">Firebase Configuration Active</h6>
                                                <small class="text-muted">Your Firebase service is properly configured</small>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-outline-success btn-sm" onclick="testFirebaseConnection()">
                                            <i class="ti ti-vial me-1"></i>Test Connection
                                        </button>
                                    </div>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="card border border-success">
                                                <div class="card-body p-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-building me-2 text-success"></i>
                                                        <small class="text-muted fw-bold text-uppercase">Project ID</small>
                                                    </div>
                                                    <div class="fw-bold text-dark">{{ $firebaseConfig->project_id ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border border-info">
                                                <div class="card-body p-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-mail me-2 text-info"></i>
                                                        <small class="text-muted fw-bold text-uppercase">Client Email</small>
                                                    </div>
                                                    <div class="fw-bold text-dark">{{ $firebaseConfig->client_email ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border border-warning">
                                                <div class="card-body p-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-id me-2 text-warning"></i>
                                                        <small class="text-muted fw-bold text-uppercase">Client ID</small>
                                                    </div>
                                                    <div class="fw-bold text-dark">{{ $firebaseConfig->client_id ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border border-primary">
                                                <div class="card-body p-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-tag me-2 text-primary"></i>
                                                        <small class="text-muted fw-bold text-uppercase">Type</small>
                                                    </div>
                                                    <div class="fw-bold">
                                                        <span class="badge bg-label-primary">{{ $firebaseConfig->type ?? 'N/A' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border border-secondary">
                                                <div class="card-body p-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-world me-2 text-secondary"></i>
                                                        <small class="text-muted fw-bold text-uppercase">Universe Domain</small>
                                                    </div>
                                                    <div class="fw-bold text-dark">{{ $firebaseConfig->universe_domain ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border {{ ($firebaseConfig->status ?? false) ? 'border-success' : 'border-danger' }}">
                                                <div class="card-body p-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-{{ ($firebaseConfig->status ?? false) ? 'check' : 'x' }} me-2 text-{{ ($firebaseConfig->status ?? false) ? 'success' : 'danger' }}"></i>
                                                        <small class="text-muted fw-bold text-uppercase">Status</small>
                                                    </div>
                                                    <div class="fw-bold">
                                                        <span class="badge bg-{{ ($firebaseConfig->status ?? false) ? 'success' : 'danger' }}">
                                                            {{ ($firebaseConfig->status ?? false) ? 'Enabled' : 'Disabled' }}
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="card border border-dark">
                                                <div class="card-body p-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-key me-2 text-dark"></i>
                                                        <small class="text-muted fw-bold text-uppercase">Private Key ID</small>
                                                    </div>
                                                    <div class="fw-bold font-monospace text-dark">{{ substr($firebaseConfig->private_key_id ?? 'N/A', 0, 20) }}...</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border border-info">
                                                <div class="card-body p-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-link me-2 text-info"></i>
                                                        <small class="text-muted fw-bold text-uppercase">Auth URI</small>
                                                    </div>
                                                    <div class="fw-bold small text-dark">{{ $firebaseConfig->auth_uri ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="card border border-info">
                                                <div class="card-body p-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-link me-2 text-info"></i>
                                                        <small class="text-muted fw-bold text-uppercase">Token URI</small>
                                                    </div>
                                                    <div class="fw-bold small text-dark">{{ $firebaseConfig->token_uri ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="card border border-primary">
                                                <div class="card-body p-3">
                                                    <div class="d-flex align-items-center mb-2">
                                                        <i class="ti ti-clock me-2 text-primary"></i>
                                                        <small class="text-muted fw-bold text-uppercase">Last Updated</small>
                                                    </div>
                                                    <div class="fw-bold text-dark">
                                                        {{ $firebaseConfig->config_uploaded_at ?? 'N/A' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <div class="avatar avatar-xl mx-auto mb-3">
                                        <span class="avatar-initial rounded bg-label-warning">
                                            <i class="ti ti-alert-triangle"></i>
                                        </span>
                                    </div>
                                    <h5 class="text-muted mb-2">No Firebase Configuration Found</h5>
                                    <p class="text-muted mb-4">Upload a Firebase service account JSON file to get started with push notifications.</p>
                                    <div class="d-flex justify-content-center">
                                        <span class="badge bg-label-info">
                                            <i class="ti ti-info-circle me-1"></i>
                                            Configuration Required
                                        </span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

            {{-- Submit Button --}}
            <div class="col-12">
                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="ti ti-device-floppy me-1"></i>Update Notification Settings
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection


@push('pageJs')
<script>
    $(document).ready(function() {
        // Enhanced file validation with Vuexy styling
        $('#firebase_config_file').on('change', function() {
            const file = this.files[0];
            const $input = $(this);
            const $feedback = $input.siblings('.invalid-feedback');
            
            if (file) {
                if (file.type !== 'application/json') {
                    $input.addClass('is-invalid');
                    $feedback.text('Please select a valid JSON file.').show();
                    $input.val('');
                } else if (file.size > 2 * 1024 * 1024) { // 2MB
                    $input.addClass('is-invalid');
                    $feedback.text('File size must be less than 2MB.').show();
                    $input.val('');
                } else {
                    $input.removeClass('is-invalid').addClass('is-valid');
                    $feedback.hide();
                }
            }
        });
        
        // Enhanced form submission with better UX
        $('#notificationForm').on('submit', function(e) {
            const $btn = $('#submitBtn');
            const originalText = $btn.html();
            
            $btn.html('<i class="ti ti-loader-2 ti-spin me-2"></i>Updating Settings...')
                .prop('disabled', true)
                .addClass('btn-loading');
        });
        
        // Enhanced Firebase test with better feedback
        window.testFirebaseConnection = function() {
            const $btn = $('button[onclick="testFirebaseConnection()"]');
            const originalText = $btn.html();
            
            $btn.html('<i class="ti ti-loader-2 ti-spin me-1"></i>Testing Connection...')
                .prop('disabled', true)
                .addClass('btn-loading');
            
            $.post('{{ route("admin.system-settings.test-firebase") }}', {
                _token: $('meta[name="csrf-token"]').attr('content')
            })
            .done(function(data) {
                if (data.success) {
                    // Show success toast/alert
                    showNotification('success', 'Firebase Connection Test', data.message);
                } else {
                    showNotification('error', 'Firebase Connection Test Failed', data.message);
                }
            })
            .fail(function(xhr) {
                const message = xhr.responseJSON?.message || 'Connection test failed. Please try again.';
                showNotification('error', 'Firebase Connection Test Failed', message);
            })
            .always(function() {
                $btn.html(originalText)
                    .prop('disabled', false)
                    .removeClass('btn-loading');
            });
        };
        
        // Enhanced notification function
        function showNotification(type, title, message) {
            // Create a simple notification element
            const notification = $(`
                <div class="alert alert-${type === 'success' ? 'success' : 'danger'} alert-dismissible fade show position-fixed" 
                     style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                    <div class="d-flex align-items-center">
                        <i class="ti ti-${type === 'success' ? 'check-circle' : 'alert-circle'} me-2"></i>
                        <div>
                            <strong>${title}</strong><br>
                            <small>${message}</small>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `);
            
            $('body').append(notification);
            
            // Auto remove after 5 seconds
            setTimeout(function() {
                notification.alert('close');
            }, 5000);
        }
    });
</script>
@endpush
