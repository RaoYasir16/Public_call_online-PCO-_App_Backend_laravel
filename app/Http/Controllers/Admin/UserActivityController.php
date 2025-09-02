<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\UsersActivityDataTable;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Spatie\Activitylog\Models\Activity;

class UserActivityController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(UsersActivityDataTable $dataTable)
    {
        return $dataTable->render('admin.activity.index');
    }

    /**
     * Get detailed activity information
     */
    public function show(string $id): JsonResponse
    {
        $activity = Activity::with(['causer', 'subject'])->findOrFail($id);

        $details = [
            'id' => $activity->id,
            'description' => $activity->description,
            'event' => $activity->event,
            'created_at' => $activity->created_at->format('Y-m-d H:i:s'),
            'causer' => $this->formatCauserDetails($activity),
            'subject' => $this->formatSubjectDetails($activity),
            'properties' => $this->formatProperties($activity),
            'changes' => $this->formatDetailedChanges($activity),
        ];

        return $this->returnJsonResponse(
            data: ['data' => $details]
        );
    }

    /**
     * Format causer details
     */
    private function formatCauserDetails(Activity $activity): array
    {
        if ( ! $activity->causer) {
            return [
                'name' => 'System',
                'type' => 'System',
                'id' => null
            ];
        }

        return [
            'name' => $activity->causer->name ?? 'Unknown',
            'type' => class_basename($activity->causer_type),
            'id' => $activity->causer->id
        ];
    }

    /**
     * Format subject details
     */
    private function formatSubjectDetails(Activity $activity): array
    {
        if ( ! $activity->subject) {
            return [
                'name' => 'Entity Deleted',
                'type' => class_basename($activity->subject_type),
                'id' => $activity->subject_id
            ];
        }

        return [
            'name' => $activity->subject->name ?? $activity->subject->id ?? 'Unknown',
            'type' => class_basename($activity->subject_type),
            'id' => $activity->subject->id
        ];
    }

    /**
     * Format properties
     */
    private function formatProperties(Activity $activity): array
    {
        $properties = $activity->properties ?? [];

        return [
            'attributes' => $properties['attributes'] ?? [],
            'old' => $properties['old'] ?? [],
            'custom' => $properties['custom'] ?? []
        ];
    }

    /**
     * Format detailed changes
     */
    private function formatDetailedChanges(Activity $activity): array
    {
        $properties = $activity->properties ?? [];
        $changes = [];

        if (isset($properties['old'], $properties['attributes'])) {
            foreach ($properties['old'] as $key => $oldValue) {
                $newValue = $properties['attributes'][$key] ?? null;
                if ($oldValue !== $newValue) {
                    $changes[] = [
                        'field' => $key,
                        'old_value' => $oldValue,
                        'new_value' => $newValue,
                        'formatted_old' => $this->formatValue($oldValue),
                        'formatted_new' => $this->formatValue($newValue)
                    ];
                }
            }
        }

        return $changes;
    }

    /**
     * Format value for display
     */
    private function formatValue($value): string
    {
        if (null === $value) {
            return '<em class="text-muted">empty</em>';
        }

        if (is_bool($value)) {
            return $value ? 'Yes' : 'No';
        }

        if (is_array($value)) {
            return json_encode($value, JSON_PRETTY_PRINT);
        }

        return (string) $value;
    }
}
