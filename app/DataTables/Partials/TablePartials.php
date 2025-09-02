<?php

namespace App\DataTables\Partials;

use Yajra\DataTables\Html\Button;

final class TablePartials
{
    /**
     * Return the list of buttons
     *
     * @return array
     */
    public static function buttonsList(): array
    {
        return [
            // Button::make('excel')
            //     ->className('btn btn-primary mx-1')
            //     ->text('<span class="fa fa-file-excel"></span>')
            //     ->attr(['title' => 'Export to Excel', 'data-bs-toggle' => 'tooltip', 'data-bs-placement' => 'top']),
            // Button::make('pdf')
            //     ->className('btn btn-primary mx-1')
            //     ->text('<span class="fa fa-file-pdf"></span>')
            //     ->attr(['title' => 'Export to PDF', 'data-bs-toggle' => 'tooltip', 'data-bs-placement' => 'top']),
            // Button::make('print')
            //     ->className('btn btn-primary mx-1')
            //     ->text('<span class="fa fa-print"></span>')
            //     ->attr(['title' => 'Print Table', 'data-bs-toggle' => 'tooltip', 'data-bs-placement' => 'top']),
            Button::make('reload')
                ->className('btn btn-primary mx-1')
                ->text('<span class="fa fa-refresh"></span>')
                ->attr(['title' => 'Reload Data', 'data-bs-toggle' => 'tooltip', 'data-bs-placement' => 'top']),
        ];
    }

    public static function domStyle(): string
    {
        $tableClasses = 'd-flex justify-content-between align-items-center';
        return '<"' . $tableClasses . '"Bfl><t><"' . $tableClasses . '"ip>';
    }

    /**
     * Get JavaScript code to initialize tooltips for DataTable buttons
     *
     * @return string
     */
    public static function tooltipInitScript(): string
    {
        return "
        // Initialize tooltips for DataTable buttons
        $(document).ready(function() {
            // Initialize tooltips on page load
            $('[data-bs-toggle=\"tooltip\"]').tooltip();
            
            // Re-initialize tooltips after DataTable redraw
            $(document).on('draw.dt', function() {
                $('[data-bs-toggle=\"tooltip\"]').tooltip();
            });
        });
        ";
    }
}
