<?php

namespace App\Services;

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ImportExportService
{
    /*
    |--------------------------------------------------------------------------
    | COLUMN HELPERS
    |--------------------------------------------------------------------------
    */

    private function getAllColumns($model)
    {
        return Schema::getColumnListing((new $model)->getTable());
    }

    private function getImportableColumns($model)
    {
        return array_diff(
            $this->getAllColumns($model),
            ['id', 'created_at', 'updated_at']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SAMPLE CSV (ALL COLUMNS)
    |--------------------------------------------------------------------------
    */

    public function getSample($model)
    {
        $columns = $this->getAllColumns($model);
        $filename = (new $model)->getTable() . '_sample.csv';

        return response()->stream(function () use ($columns) {

            $file = fopen('php://output', 'w');

            fputcsv($file, $columns);

            // optional blank row
            fputcsv($file, array_fill(0, count($columns), ''));

            fclose($file);
        }, 200, [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT (ELOQUENT BASED)
    |--------------------------------------------------------------------------
    */

    public function import($file, $model)
    {
        $modelInstance = new $model;
        $importableColumns = $this->getImportableColumns($model);

        $sheets = Excel::toArray([], $file);

        if (!isset($sheets[0]) || empty($sheets[0])) {
            return false;
        }

        $rows = $sheets[0];

        $header = array_map('trim', $rows[0]);
        unset($rows[0]);

        $chunkSize = 200;
        $chunk = [];

        foreach ($rows as $row) {

            $rowData = [];

            foreach ($importableColumns as $column) {

                $index = array_search($column, $header);

                if ($index !== false) {
                    $rowData[$column] = isset($row[$index]) ? trim($row[$index]) : null;
                }
            }

            // skip empty rows
            if (!array_filter($rowData)) {
                continue;
            }

            /*
            |--------------------------------------------------------------
            | OPTIONAL LOGIC (customize per project)
            |--------------------------------------------------------------
            */

            // auto slug if name exists
            if (isset($rowData['name']) && !empty($rowData['name'])) {
                $rowData['slug'] = Str::slug($rowData['name']);
            }

            // default active
            if (isset($rowData['is_active']) && $rowData['is_active'] === '') {
                $rowData['is_active'] = 1;
            }

            $chunk[] = $rowData;

            if (count($chunk) >= $chunkSize) {
                $this->insertChunk($model, $chunk);
                $chunk = [];
            }
        }

        if (!empty($chunk)) {
            $this->insertChunk($model, $chunk);
        }

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | INSERT CHUNK (ELOQUENT)
    |--------------------------------------------------------------------------
    */

    private function insertChunk($model, $rows)
    {
        foreach ($rows as $row) {
            $model::create($row); // timestamps auto handled
        }
    }

    /*
    |--------------------------------------------------------------------------
    | EXPORT (CSV / EXCEL / PDF)
    |--------------------------------------------------------------------------
    */

    public function export($model, $type)
    {
        $modelInstance = new $model;
        $table = $modelInstance->getTable();
        $columns = $this->getAllColumns($model);

        $filename = $table . '_export';

        /*
        |--------------------------------------------------------------------------
        | CSV EXPORT (STREAM)
        |--------------------------------------------------------------------------
        */

        if ($type === 'csv') {

            return response()->stream(function () use ($model, $columns) {

                $file = fopen('php://output', 'w');

                fputcsv($file, $columns);

                $model::chunk(500, function ($rows) use ($file, $columns) {

                    foreach ($rows as $row) {

                        $line = [];

                        foreach ($columns as $column) {
                            $line[] = $row->$column;
                        }

                        fputcsv($file, $line);
                    }
                });

                fclose($file);
            }, 200, [
                "Content-Type" => "text/csv",
                "Content-Disposition" => "attachment; filename={$filename}.csv",
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | EXCEL EXPORT
        |--------------------------------------------------------------------------
        */

        if ($type === 'excel') {

            $dataArray = [];
            $dataArray[] = $columns;

            $model::chunk(500, function ($rows) use (&$dataArray, $columns) {

                foreach ($rows as $row) {

                    $line = [];

                    foreach ($columns as $column) {
                        $line[] = $row->$column;
                    }

                    $dataArray[] = $line;
                }
            });

            return Excel::download(new class($dataArray) implements
                \Maatwebsite\Excel\Concerns\FromArray {

                private $data;

                public function __construct($data)
                {
                    $this->data = $data;
                }

                public function array(): array
                {
                    return $this->data;
                }
            }, $filename . '.xlsx');
        }

        /*
        |--------------------------------------------------------------------------
        | PDF EXPORT
        |--------------------------------------------------------------------------
        */

        if ($type === 'pdf') {

            $data = $model::all();

            $html = '<table border="1" width="100%" cellpadding="5" cellspacing="0">';
            $html .= '<thead><tr>';

            foreach ($columns as $column) {
                $html .= "<th>{$column}</th>";
            }

            $html .= '</tr></thead><tbody>';

            foreach ($data as $row) {

                $html .= '<tr>';

                foreach ($columns as $column) {
                    $html .= '<td>' . $row->$column . '</td>';
                }

                $html .= '</tr>';
            }

            $html .= '</tbody></table>';

            return Pdf::loadHTML($html)->download($filename . '.pdf');
        }

        abort(404);
    }
}
