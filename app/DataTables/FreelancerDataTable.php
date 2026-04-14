<?php

namespace App\DataTables;

use App\DataTables\Partials\TablePartials;
use App\Enums\Booking\StatusEnum;
use App\Enums\User\UserTypeEnum;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class FreelancerDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param  QueryBuilder  $query  Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->editColumn('updated_at', fn(User $user) => Carbon::parse($user->updated_at)->format('Y-m-d H:i a'))
            ->editColumn('basic_details', fn($query) => $this->basicDetails($query))
            ->editColumn('avg_rating', fn($query) => round($query->reviews->avg('rating'), 2))
            ->editColumn('jobs_done', fn($query) => $query->freelancerBookings->where('status', StatusEnum::COMPLETED)->count())
            ->editColumn('price', fn($query) => intval($query->price) ?? 0)
            ->editColumn('per_side', fn($query) => intval($query->per_side) ?? 0)
            ->editColumn('per_hour', fn($query) => intval($query->per_hour) ?? 0)
            ->editColumn('cover_picture', function ($query) {
                $imageUrl = $query->freelancerDetail?->cover_picture ?? asset('assets/admin/img/avatars/no-avatar.png');
                return "<img src='{$imageUrl}' alt='Cover' width='60' class='rounded' />";
            })
            
            ->editColumn('status', fn($query) => "<div class='badge {$query->status->color()}'>{$query->status->label()}</div>")
            ->editColumn('contact', fn($query) => "<b>Email: </b><a href='mailto:{$query->email}'>{$query->email}</a><br><b>Phone: </b> {$query->phone}")
            ->addColumn('action', 'admin.freelancers.action')
            ->filterColumn('category_name', function ($query, $keyword): void {
                $query->where('freelancer_categories.name', 'like', "%{$keyword}%");
            })
            ->filterColumn('status', function ($query, $keyword): void {
                $query->where('users.status', 'like', "%{$keyword}%");
            })
            ->filterColumn('promoted', function ($query, $keyword): void {
                $query->where('freelancer_details.promoted', 'like', "%{$keyword}%");
            })
            ->filterColumn('price', function ($query, $keyword): void {
                $query->where('freelancer_details.price', 'like', "%{$keyword}%");
            })
            ->filterColumn('per_side', function ($query, $keyword): void {
                $query->where('freelancer_details.per_side', 'like', "%{$keyword}%");
            })
            ->filterColumn('per_hour', function ($query, $keyword): void {
                $query->where('freelancer_details.per_hour', 'like', "%{$keyword}%");
            })
            ->filterColumn('cover_picture', function ($query, $keyword): void {
                $query->where('freelancer_details.cover_picture', 'like', "%{$keyword}%");
            })
            ->filterColumn('updated_at', function ($query, $keyword): void {
                $query->where('users.updated_at', 'like', "%{$keyword}%");
            })
            ->filterColumn('basic_details', function ($query, $keyword): void {
                $query->where(function ($q) use ($keyword): void {
                    $q->where('users.name', 'like', "%{$keyword}%")
                        ->orWhere('users.email', 'like', "%{$keyword}%")
                        ->orWhere('users.phone', 'like', "%{$keyword}%")
                        ->orWhere('countries.name', 'like', "%{$keyword}%")
                        ->orWhere('cities.name', 'like', "%{$keyword}%")
                        ->orWhereRaw("CONCAT('PCO-F-', LPAD(users.id, 4, '0')) LIKE ?", ["%{$keyword}%"]);
                });
            })
            ->filterColumn('contact', function ($query, $keyword): void {
                $query->where(function ($q) use ($keyword): void {
                    $q->where('users.email', 'like', "%{$keyword}%")
                        ->orWhere('users.phone', 'like', "%{$keyword}%");
                });
            })
            ->rawColumns(['action', 'status', 'promoted', 'basic_details', 'contact', 'cover_picture'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['freelancerDetail.category', 'country', 'city'])
            ->leftJoin('freelancer_details', 'users.id', '=', 'freelancer_details.user_id')
            ->leftJoin('freelancer_categories', 'freelancer_details.category_id', '=', 'freelancer_categories.id')
            ->leftJoin('countries', 'users.country_id', '=', 'countries.id')
            ->leftJoin('cities', 'users.city_id', '=', 'cities.id')
            ->select([
                'users.*',
                'freelancer_categories.name as category_name',
                'freelancer_details.promoted',
                'freelancer_details.price',
                'freelancer_details.per_side',
                'freelancer_details.per_hour',
                'freelancer_details.promoted_date'
            ])
            ->where('users.user_type', UserTypeEnum::FREELANCER)
            ->orderBy('users.created_at', 'DESC');
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('freelancers-table')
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
            Column::computed('basic_details')
                ->addClass('d-flex')
                ->searchable(true)
                ->orderable(false),
            Column::computed('contact')
                ->searchable(true)
                ->orderable(false),
            Column::make('category_name')
                ->title('Category')
                ->searchable(true)
                ->orderable(true),
            Column::computed('avg_rating')
                ->searchable(false)
                ->orderable(false),
            Column::computed('jobs_done')
                ->searchable(false)
                ->orderable(false),
            Column::make('status')
                ->title('Status')
                ->searchable(true)
                ->orderable(true),
            Column::make('promoted')
                ->title('Promoted')
                ->searchable(true)
                ->orderable(true),
            Column::make('price')
                ->title('Price')
                ->searchable(true)
                ->orderable(true),
            Column::make('per_side')
                ->title('Per Side')
                ->searchable(true)
                ->orderable(true),
            Column::make('per_hour')
                ->title('per_hour')
                ->searchable(true)
                ->orderable(true),
            Column::make('cover_picture')
                ->title('Cover_Picture')
                ->searchable(true)
                ->orderable(true),
            Column::make('updated_at')
                ->title('Updated At')
                ->searchable(true)
                ->orderable(true),
            Column::computed('action')
                ->exportable(false)
                ->printable(false)
                ->width(60)
                ->addClass('text-center')
                ->searchable(false)
                ->orderable(false),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'freelancers_' . date('YmdHis');
    }

    private function basicDetails($query): string
    {
        return "
                <div class='d-flex align-items-center'>
                    <div class='avatar avatar-lg me-2'>
                        <img loading='lazy' src='{$query->profile_picture_url}' alt='Avatar' class='rounded-circle' />
                    </div>
                    <div>
                        <p class='mb-0'><b>ID: </b> {$query->freelancer_id}</p>
                        <p class='mb-0'><b>Name: </b> {$query->name}</p>
                        <p class='mb-0'><b>Country: </b> {$query->country?->name}</p>
                        <p class='mb-0'><b>City: </b> {$query->city?->name}</p>
                    </div>
                </div>";
    }
}
