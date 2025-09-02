<?php

namespace App\DataTables;

use App\DataTables\Partials\TablePartials;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Spatie\Activitylog\Models\Activity;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class UsersActivityDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('created_at', fn (Activity $activity) => Carbon::parse($activity->created_at)->format('Y-m-d H:i a'))
            ->editColumn('subject_type', fn (Activity $record) => $this->formatSubjectType($record->subject_type))
            ->editColumn('event', fn (Activity $activity) => $this->formatEvent($activity->event))
            ->editColumn('description', fn (Activity $activity) => $this->formatDescription($activity))
            ->addColumn('causer', fn (Activity $activity) => $this->formatCauser($activity))
            ->addColumn('action', fn (Activity $activity) => $this->formatAction($activity))
            ->rawColumns(['event', 'description', 'causer', 'action'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(Activity $model): QueryBuilder
    {
        return $model->newQuery()->orderBy('created_at', 'DESC');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('activity-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->dom(TablePartials::domStyle())
            ->selectStyleSingle()
            ->buttons(TablePartials::buttonsList());
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('created_at')
                ->title('Date & Time')
                ->width('150px'),
            Column::computed('causer')
                ->title('Performed By')
                ->width('120px'),
            Column::make('event')
                ->title('Action')
                ->width('100px'),
            Column::make('subject_type')
                ->title('Entity Type')
                ->width('120px'),
            Column::computed('description')
                ->title('Description')
                ->width('250px'),
            Column::computed('action')
                ->title('Details')
                ->width('80px')
                ->exportable(false)
                ->printable(false)
                ->orderable(false),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'Activity_' . date('YmdHis');
    }

    /**
     * Format subject type for display
     */
    private function formatSubjectType(?string $subjectType): string
    {
        if ( ! $subjectType) {
            return 'Unknown';
        }

        $className = mb_substr($subjectType, mb_strrpos($subjectType, '\\') + 1);
        return preg_replace('/(?<!\ )[A-Z]/', ' $0', $className);
    }

    /**
     * Format event with badge styling
     */
    private function formatEvent(?string $event): string
    {
        if ( ! $event) {
            return "<span class='badge badge-secondary'>Unknown</span>";
        }

        $badgeClass = match($event) {
            'created' => 'badge-success',
            'updated' => 'badge-warning',
            'deleted' => 'badge-danger',
            default => 'badge-info'
        };

        return "<span class='badge {$badgeClass}'>" . ucfirst($event) . "</span>";
    }

    /**
     * Format description
     */
    private function formatDescription(Activity $activity): string
    {
        return $activity->description ?? 'No description available';
    }

    /**
     * Format causer information
     */
    private function formatCauser(Activity $activity): string
    {
        if ( ! $activity->causer) {
            return '<span class="text-muted">System</span>';
        }

        $causerName = $activity->causer->name ?? 'Unknown';
        return "<strong>{$causerName}</strong>";
    }



    /**
     * Format action button
     */
    private function formatAction(Activity $activity): string
    {
        return "<button class='btn btn-sm btn-outline-primary view-details' 
                        data-activity-id='{$activity->id}'
                        title='View Details'>
                    <i class='ti ti-eye'></i>
                </button>";
    }
}
