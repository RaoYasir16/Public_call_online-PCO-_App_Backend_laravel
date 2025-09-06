@extends('admin.layouts.app')
@section('content')
    <div class="row">
        <div class="col-xl-12 mb-4 col-lg-12 col-12">
            <div class="card h-100">
                <div class="card-header bg-gradient-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-bell me-3 fs-4"></i>
                            <div>
                                <h5 class="card-title mb-0 text-uppercase fw-bold">
                                    Notification Settings
                                </h5>
                                <small class="opacity-75">Configure push notification services and Firebase integration</small>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-light text-dark px-3 py-2">
                                <i class="fas fa-cog me-1"></i>
                                System Configuration
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-xl-12 col-lg-12 col-12">
            <div class="card shadow-sm">
                <form action="{{ route('admin.system-settings.notifications') }}" method="POST" enctype="multipart/form-data" id="notificationForm">
                    @csrf
                    @php($firebaseConfig = json_decode($notificationSettings->where('key', \App\Enums\SystemSettingEnum::FIREBASE_CONFIG)->first()?->value))
                    
                    <div class="card-header bg-light border-bottom">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary rounded-circle p-2 me-3">
                                    <i class="fas fa-fire text-white"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Firebase Cloud Messaging</h6>
                                    <small class="text-muted">Configure Firebase for push notifications</small>
                                </div>
                            </div>
                            <div class="d-flex align-items-center">
                                <label class="form-check-label me-2" for="firebase_status">
                                    {{ ($firebaseConfig->status ?? false) ? 'Enabled' : 'Disabled' }}
                                </label>
                                @include('admin.partials.switches.success-switch', [
                                    'name' => "firebase_status",
                                    'checked' => $firebaseConfig->status ?? false,
                                ])
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <!-- File Upload Section -->
                        <div class="mb-4">
                            <label for="firebase_config_file" class="form-label fw-semibold">
                                <i class="fas fa-upload me-2"></i>Firebase Service Account JSON File
                            </label>
                            
                            <div class="file-upload-area" id="fileUploadArea">
                                <div class="file-upload-content text-center">
                                    <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
                                    <h6 class="mb-2">Drop your JSON file here or click to browse</h6>
                                    <p class="text-muted mb-3">Supported format: .json (Max size: 2MB)</p>
                                    <input type="file" 
                                           class="form-control d-none @error('firebase_config_file') is-invalid @enderror" 
                                           id="firebase_config_file" 
                                           name="firebase_config_file" 
                                           accept=".json" />
                                    <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('firebase_config_file').click()">
                                        <i class="fas fa-folder-open me-2"></i>Choose File
                                    </button>
                                </div>
                            </div>
                            
                            @error('firebase_config_file')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            
                            <div class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Upload your Firebase service account JSON file to automatically configure all Firebase settings.
                            </div>
                        </div>

                        <!-- Current Configuration Display -->
                        @if($firebaseConfig && isset($firebaseConfig->project_id))
                            <div class="configuration-display">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <h6 class="mb-0 fw-bold">Current Firebase Configuration</h6>
                                    </div>
                                    <button type="button" class="btn btn-outline-info btn-sm" onclick="testFirebaseConnection()">
                                        <i class="fas fa-vial me-1"></i>Test Connection
                                    </button>
                                </div>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="config-item">
                                            <label class="config-label">Project ID</label>
                                            <div class="config-value">{{ $firebaseConfig->project_id ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="config-item">
                                            <label class="config-label">Client Email</label>
                                            <div class="config-value">{{ $firebaseConfig->client_email ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="config-item">
                                            <label class="config-label">Client ID</label>
                                            <div class="config-value">{{ $firebaseConfig->client_id ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="config-item">
                                            <label class="config-label">Type</label>
                                            <div class="config-value">
                                                <span class="badge bg-info">{{ $firebaseConfig->type ?? 'N/A' }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="config-item">
                                            <label class="config-label">Universe Domain</label>
                                            <div class="config-value">{{ $firebaseConfig->universe_domain ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="config-item">
                                            <label class="config-label">Status</label>
                                            <div class="config-value">
                                                <span class="badge {{ ($firebaseConfig->status ?? false) ? 'bg-success' : 'bg-danger' }}">
                                                    <i class="fas fa-{{ ($firebaseConfig->status ?? false) ? 'check' : 'times' }} me-1"></i>
                                                    {{ ($firebaseConfig->status ?? false) ? 'Enabled' : 'Disabled' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="config-item">
                                            <label class="config-label">Private Key ID</label>
                                            <div class="config-value font-monospace">{{ substr($firebaseConfig->private_key_id ?? 'N/A', 0, 20) }}...</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="config-item">
                                            <label class="config-label">Auth URI</label>
                                            <div class="config-value small">{{ $firebaseConfig->auth_uri ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="config-item">
                                            <label class="config-label">Token URI</label>
                                            <div class="config-value small">{{ $firebaseConfig->token_uri ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="config-item">
                                            <label class="config-label">Last Updated</label>
                                            <div class="config-value">
                                                <i class="fas fa-clock me-1"></i>
                                                {{ $firebaseConfig->config_uploaded_at ?? 'N/A' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-exclamation-triangle fa-2x text-warning mb-3"></i>
                                <h6 class="text-muted">No Firebase configuration found</h6>
                                <p class="text-muted">Upload a Firebase service account JSON file to get started.</p>
                            </div>
                        @endif
                    </div>

                    <div class="card-footer bg-light border-top py-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted small">
                                <i class="fas fa-shield-alt me-1"></i>
                                Your configuration is stored securely
                            </div>
                            <div>
                                <button type="button" class="btn btn-outline-secondary me-2" onclick="resetForm()">
                                    <i class="fas fa-undo me-1"></i>Reset
                                </button>
                                <button type="submit" class="btn btn-primary" id="submitBtn">
                                    <i class="fas fa-save me-1"></i>Update Settings
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

    </div>
@endsection

@push('pageCss')
<style>
    .file-upload-area {
        border: 2px dashed #dee2e6;
        border-radius: 8px;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        background: #f8f9fa;
        cursor: pointer;
    }
    
    .file-upload-area:hover {
        border-color: #0d6efd;
        background: #e7f1ff;
    }
    
    .file-upload-area.dragover {
        border-color: #0d6efd;
        background: #e7f1ff;
        transform: scale(1.02);
    }
    
    .config-item {
        background: #f8f9fa;
        border-radius: 6px;
        padding: 1rem;
        margin-bottom: 0.5rem;
        border-left: 4px solid #0d6efd;
    }
    
    .config-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #6c757d;
        margin-bottom: 0.25rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .config-value {
        font-size: 0.95rem;
        color: #212529;
        word-break: break-all;
    }
    
    .configuration-display {
        background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 8px;
        padding: 1.5rem;
        border: 1px solid #dee2e6;
    }
    
    .bg-gradient-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
    }
    
    .card {
        border: none;
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        transition: all 0.3s ease;
    }
    
    .card:hover {
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    
    .btn {
        border-radius: 6px;
        font-weight: 500;
        transition: all 0.3s ease;
    }
    
    .btn:hover {
        transform: translateY(-1px);
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.5rem 0.75rem;
        border-radius: 6px;
    }
    
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }
    
    .alert {
        border-radius: 8px;
        border: none;
    }
    
    .alert-success {
        background: linear-gradient(135deg, #d1edff 0%, #c3f0ca 100%);
        color: #0f5132;
    }
    
    .alert-danger {
        background: linear-gradient(135deg, #f8d7da 0%, #f5c2c7 100%);
        color: #842029;
    }
    
    .alert-warning {
        background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);
        color: #664d03;
    }
    
    .alert-info {
        background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
        color: #055160;
    }
</style>
@endpush

@push('pageJs')
<script>
    // File upload area drag and drop functionality
    const fileUploadArea = document.getElementById('fileUploadArea');
    const fileInput = document.getElementById('firebase_config_file');
    
    // Drag and drop events
    fileUploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        fileUploadArea.classList.add('dragover');
    });
    
    fileUploadArea.addEventListener('dragleave', function(e) {
        e.preventDefault();
        fileUploadArea.classList.remove('dragover');
    });
    
    fileUploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        fileUploadArea.classList.remove('dragover');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            fileInput.files = files;
            validateFile(files[0]);
        }
    });
    
    // Click to upload
    fileUploadArea.addEventListener('click', function() {
        fileInput.click();
    });
    
    // File input change event
    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            validateFile(file);
        }
    });
    
    // File validation function
    function validateFile(file) {
        // Check file type
        if (file.type !== 'application/json') {
            showAlert('Please select a valid JSON file.', 'danger');
            fileInput.value = '';
            return;
        }
        
        // Check file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            showAlert('File size must be less than 2MB.', 'danger');
            fileInput.value = '';
            return;
        }
        
        // Validate JSON content
        const reader = new FileReader();
        reader.onload = function(e) {
            try {
                const jsonContent = JSON.parse(e.target.result);
                const requiredFields = ['project_id', 'private_key_id', 'private_key', 'client_email', 'client_id', 'auth_uri', 'token_uri'];
                
                for (const field of requiredFields) {
                    if (!jsonContent[field]) {
                        showAlert(`Invalid Firebase JSON file. Missing required field: ${field}`, 'danger');
                        fileInput.value = '';
                        return;
                    }
                }
                
                // Show success message
                showAlert('Valid Firebase configuration file detected!', 'success');
                
                // Update file upload area display
                updateFileUploadDisplay(file);
                
            } catch (error) {
                showAlert('Invalid JSON file. Please check the file format.', 'danger');
                fileInput.value = '';
            }
        };
        reader.readAsText(file);
    }
    
    // Update file upload area display
    function updateFileUploadDisplay(file) {
        const content = fileUploadArea.querySelector('.file-upload-content');
        content.innerHTML = `
            <i class="fas fa-file-upload fa-3x text-success mb-3"></i>
            <h6 class="mb-2 text-success">File Selected Successfully!</h6>
            <p class="text-muted mb-3">${file.name} (${formatFileSize(file.size)})</p>
            <button type="button" class="btn btn-outline-primary" onclick="resetFileUpload()">
                <i class="fas fa-upload me-2"></i>Change File
            </button>
        `;
    }
    
    // Reset file upload area
    function resetFileUpload() {
        fileInput.value = '';
        const content = fileUploadArea.querySelector('.file-upload-content');
        content.innerHTML = `
            <i class="fas fa-cloud-upload-alt fa-3x text-muted mb-3"></i>
            <h6 class="mb-2">Drop your JSON file here or click to browse</h6>
            <p class="text-muted mb-3">Supported format: .json (Max size: 2MB)</p>
            <button type="button" class="btn btn-outline-primary" onclick="document.getElementById('firebase_config_file').click()">
                <i class="fas fa-folder-open me-2"></i>Choose File
            </button>
        `;
    }
    
    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // Show alert message
    function showAlert(message, type) {
        // Remove existing alerts
        const existingAlerts = document.querySelectorAll('.file-upload-alert');
        existingAlerts.forEach(alert => alert.remove());
        
        // Create new alert
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} file-upload-alert mt-3`;
        alertDiv.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
            ${message}
        `;
        
        // Insert after file upload area
        fileUploadArea.parentNode.insertBefore(alertDiv, fileUploadArea.nextSibling);
        
        // Remove alert after 5 seconds
        setTimeout(() => {
            alertDiv.remove();
        }, 5000);
    }
    
    // Reset form function
    function resetForm() {
        if (confirm('Are you sure you want to reset the form? This will clear all changes.')) {
            document.getElementById('notificationForm').reset();
            resetFileUpload();
        }
    }
    
    // Form submission with loading state
    document.getElementById('notificationForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        const originalText = submitBtn.innerHTML;
        
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Updating...';
        submitBtn.disabled = true;
        
        // Re-enable button after 10 seconds as fallback
        setTimeout(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }, 10000);
    });
    
    // Test Firebase connection
    function testFirebaseConnection() {
        const testBtn = document.querySelector('button[onclick="testFirebaseConnection()"]');
        const originalText = testBtn.innerHTML;
        
        testBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Testing...';
        testBtn.disabled = true;
        
        fetch('{{ route("admin.system-settings.test-firebase") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('Firebase connection test successful! ' + data.message, 'success');
            } else {
                showAlert('Firebase connection test failed: ' + data.message, 'danger');
            }
        })
        .catch(error => {
            showAlert('Firebase connection test error: ' + error.message, 'danger');
        })
        .finally(() => {
            testBtn.innerHTML = originalText;
            testBtn.disabled = false;
        });
    }

    // Auto-hide alerts after page load
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }, 5000);
        });
    });
</script>
@endpush
