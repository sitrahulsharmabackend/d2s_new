<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;

class DataTableService
{

    public function process($request, $query, array $columns, callable $modifyQuery = null)
    {
        $draw = $request->draw;
        $start = $request->start;
        $rowperpage = $request->length;
        $columnIndex_arr = $request->order;
        $columnName_arr = $request->columns;
        $search_arr = (array) $request->search;
        $searchValue = $search_arr['value'];

        if (isset($columnIndex_arr[0])) {
        $columnIndex = (isset($columnIndex_arr[0]->column)) ? (int) $columnIndex_arr[0]->column : (int) $columnIndex_arr[0]['column'];
        $columnSortOrder = (isset($columnIndex_arr[0]->dir)) ? (string) $columnIndex_arr[0]->dir : (string) $columnIndex_arr[0]['dir'];
        }else{
            $columnIndex =  0;
            $columnSortOrder = 'asc';
        }
        $columnName = isset($columns[$columnIndex]) ? $columns[$columnIndex] : $columns[0];

        if ($modifyQuery !== null) {
            $query = $modifyQuery($query);
        }

        if (!empty($searchValue)) {
            $query->where(function($q) use ($columns, $columnName_arr, $searchValue) {
                foreach ($columnName_arr as $key => $column) {
                    if ($column['searchable'] == 'true' && isset($columns[$key])) {
                        $q->orWhere($columns[$key], 'like', '%' . $searchValue . '%');
                    }
                }
            });
        }

        $totalRecords = $query->count();

        $query->orderBy($columnName, $columnSortOrder)
              ->skip($start)
              ->take($rowperpage);

        $data = $query->get();

        $response = [
            "draw" => intval($draw),
            "recordsTotal" => $totalRecords,
            "recordsFiltered" => $totalRecords,
            "data" => $data,
        ];

        return new JsonResponse($response);
    }
}
