<div class="activity-details">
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
                        <div class="col-8">{{ $activity['id'] }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4"><strong>Event:</strong></div>
                        <div class="col-8">
                            <span class="badge badge-{{ $activity['event'] === 'created' ? 'success' : ($activity['event'] === 'updated' ? 'warning' : 'danger') }}">
                                {{ ucfirst($activity['event']) }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4"><strong>Description:</strong></div>
                        <div class="col-8">{{ $activity['description'] }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4"><strong>Date & Time:</strong></div>
                        <div class="col-8">{{ $activity['created_at'] }}</div>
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
                        <div class="col-8">{{ $activity['causer']['name'] }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4"><strong>Type:</strong></div>
                        <div class="col-8">{{ $activity['causer']['type'] }}</div>
                    </div>
                    @if($activity['causer']['id'])
                    <div class="row mb-2">
                        <div class="col-4"><strong>ID:</strong></div>
                        <div class="col-8">{{ $activity['causer']['id'] }}</div>
                    </div>
                    @endif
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
                        <div class="col-8">{{ $activity['subject']['name'] }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4"><strong>Type:</strong></div>
                        <div class="col-8">{{ $activity['subject']['type'] }}</div>
                    </div>
                    <div class="row mb-2">
                        <div class="col-4"><strong>ID:</strong></div>
                        <div class="col-8">{{ $activity['subject']['id'] }}</div>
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
                    @if(count($activity['changes']) > 0)
                        @foreach($activity['changes'] as $change)
                            <div class="change-item mb-3 p-2 border rounded">
                                <div class="fw-bold text-primary mb-1">{{ ucfirst(str_replace('_', ' ', $change['field'])) }}</div>
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted">Before:</small><br>
                                        <span class="text-danger">{!! $change['formatted_old'] !!}</span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">After:</small><br>
                                        <span class="text-success">{!! $change['formatted_new'] !!}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="text-muted">
                            <i class="ti ti-info-circle me-1"></i>
                            No field changes recorded
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if(!empty($activity['properties']['custom']))
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h6 class="card-title mb-0">
                        <i class="ti ti-settings me-2"></i>
                        Additional Properties
                    </h6>
                </div>
                <div class="card-body">
                    <pre class="bg-light p-3 rounded"><code>{{ json_encode($activity['properties']['custom'], JSON_PRETTY_PRINT) }}</code></pre>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
