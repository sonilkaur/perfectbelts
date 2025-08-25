<?php

namespace App\Http\Controllers;

use App\Models\Visit;
use App\Models\Admin;
use Carbon\Carbon;
use Illuminate\Http\Request;

class VisitController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        $users = (new Admin)->service(['id_not' => session('admin_id')]);
        return view('visits.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     * @author Sonil Kaur
     * @created 02-11-2024 10:00 AM
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $edit = false;
        $route = 'visits.store';
        $users = (new Admin)->service(['id_not' => session('admin_id')]);
        $data = (new Visit());
        return view('visits.create', compact('edit', 'route', 'users', 'data'));
    }

    /**
     * Store a newly created resource in storage.
     * @author Sonil Kaur
     * @created 02-11-2024 10:00 AM
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $inputs = $request->all();
        // dd($inputs);
        $validator =   (new Visit)->validate($inputs);
        if ($validator->fails()) {
            return  validationResponse(false, 207, $validator->getMessageBag(), '', 2);
        }
        // validation code end
        $inputs['user_id'] = (parentId() > 0) ? userId() : $inputs['user_id'];
        $userId =   $inputs['user_id'];
        $type = $inputs['type'];
        $visitDate = $inputs['visit_date'];
        $visitTime = $inputs['visit_time'];
        // Get the last visit entry for this user on this date
        $lastVisit = Visit::where('user_id', $userId)
            ->where('visit_date', $visitDate)
            ->orderBy('id', 'desc')
            ->first();

        // Rules
        if ($type == 1) { // IN
            if ($lastVisit && $lastVisit->type == 1) {
                return validationResponse(false, 206, "You cannot add a new IN without completing the previous IN/OUT pair.");
            }
        }

        if ($type == 2) { // OUT
            if (!$lastVisit || $lastVisit->type != 1) {
                return validationResponse(false, 206, "You cannot add an OUT without a pending IN.");
            }
        }
        try {
            \DB::beginTransaction();

            $visit = (new Visit)->store($inputs);
            // If OUT, calculate total time from last IN
            if ($type == 2 && $lastVisit && $lastVisit->type == 1) {
                $inTime = Carbon::parse($lastVisit->visit_time);
                $outTime = Carbon::parse($visitTime);

                $diff = $inTime->diff($outTime);
                $totalTime = $diff->format('%H:%I');

                (new Visit)->store(['total_time' => $totalTime], $visit);
            }
            \DB::commit();

            $messages = __('common.created');

            return  validationResponse(true, 200, $messages, route('visits.index'));
        } catch (\Exception $e) {
            \DB::rollBack();
            return validationResponse(false, 206,  __('common.server_error') . exception($e));
        }
    }

    /**
     * Show the form for editing the specified resource.
     * @author Sonil Kaur
     * @created 02-11-2024 10:00 AM
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $data =   (new Visit)->find($id);
        if (!is_object($data)) {
            return  redirect()->route('visits.index')->with('error', __('common.not_found'));
        }
        $edit = true;
        $route = ['visits.update', $id];
        $users = (new Admin)->service(['id_not' => session('admin_id')]);
        return view('visits.create', compact('data', 'route', 'edit', 'users'));
    }

    /**
     * Update the specified resource in storage.
     * @author Sonil Kaur
     * @created 02-11-2024 10:00 AM
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function update($id, Request $request)
    {
        $inputs = $request->all();
        // dd($inputs);
        $validator =   (new Visit)->validate($inputs, $id);
        if ($validator->fails()) {
            return  validationResponse(false, 207, $validator->getMessageBag(), '', 2);
        }
        $inputs['user_id'] = (parentId() > 0) ? userId() : $inputs['user_id'];
        $userId =   $inputs['user_id'];
        $type = $inputs['type'];
        $visitDate = $inputs['visit_date'];
        $visitTime = $inputs['visit_time'];

        try {
            \DB::beginTransaction();

            (new Visit)->store($inputs, $id);
            if ($type == 1) { // Updating IN
                // Find the OUT that comes AFTER this IN
                $outVisit = Visit::where('user_id', $userId)
                    ->where('visit_date', $visitDate)
                    ->where('type', 2)
                    ->where('id', '>', $id) // OUT must be after this IN
                    ->orderBy('id', 'asc')
                    ->first();

                if ($outVisit) {
                    $inTime = Carbon::parse($visitTime);
                    $outTime = Carbon::parse($outVisit->visit_time);

                    $totalTime = $inTime->diff($outTime)->format('%H:%I');

                    $outVisit->update(['total_time' => $totalTime]);
                }
            } elseif ($type == 2) { // Updating OUT
                // Find the IN that comes BEFORE this OUT
                $inVisit = Visit::where('user_id', $userId)
                    ->where('visit_date', $visitDate)
                    ->where('type', 1)
                    ->where('id', '<', $id) // IN must be before this OUT
                    ->orderBy('id', 'desc')
                    ->first();

                if ($inVisit) {
                    $inTime = Carbon::parse($inVisit->visit_time);
                    $outTime = Carbon::parse($visitTime);

                    $totalTime = $inTime->diff($outTime)->format('%H:%I');

                    // update OUT
                    Visit::where('id', $id)->update(['total_time' => $totalTime]);
                }
            }

            \DB::commit();

            $messages = __('common.updated');

            return  validationResponse(true, 200, $messages, route('visits.index'));
        } catch (\Exception $e) {
            \DB::rollBack();
            return validationResponse(false, 206,  __('common.server_error') . exception($e));
        }
    }

    /**
     * Remove the specified resource from storage.
     * @author Sonil Kaur
     * @created 02-11-2024 10:00 AM
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function drop($id)
    {

        $data = (new Admin)->find($id);
        if (!is_object($data)) {
            return validationResponse(false, 206, __('common.not-found'));
        }

        try {
            \DB::beginTransaction();
            (new Admin)->drop($id);
            \DB::commit();
            return response()->json(['status' => true, 'message' => __('common.deleted')]);
        } catch (\Exception $exception) {
            \DB::rollBack();
            return response()->json(['status' => false, 'message' => __('common.server_error')]);
        }
    }

    /**
     * Get Bonds by ajax pagination
     * @author Sonil Kaur
     * @created 02-11-2024 10:00 AM
     * @param Request $request
     * @return Array
     */
    public function ajaxPaginate(Request $request)
    {
        $inputs = $request->all();

        $keyword = $request->keyword ?? '';
        $filterData = ['keyword' => $keyword];
        $parentId = session('parent_id');
        if ((int)$parentId > 0) {
            $filterData['user_id'] = session('admin_id');
        }
        $filterData += $inputs;
        $limit = $request->limit ?? defaultPerPage();
        $sortOn = $request->sortBy ?? 0;
        $sortOrder = $request->sortOrder ?? 'asc';
        try {
            $sessionVars = [
                'filter_visit' => $filterData
            ];
            session($sessionVars);
            $request->session()->regenerate();
            $data = (new Visit)->getvisits($filterData, $limit, $sortOn, $sortOrder);

            return view('visits.visits-data', compact('data'));
        } catch (\Exception $e) {
            return validationResponse(false, 206, __('common.server_error' . $e->getMessage()));
        }
    }
    public function downloadCSV()
    {
        $filterData = session('filter_visit');
        $limit = '';
        $sortOn =  0;
        $sortOrder = 'asc';
        $visits = (new Visit)->getvisits($filterData, $limit, $sortOn, $sortOrder, false);

        $filename = "visits_report_" . date('Ymd_His') . ".csv";
        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['S.No', 'Name', 'Address', 'Lat/Long', 'Type', 'Date & Time', 'Total Time'];

        $callback = function () use ($visits, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $i = 1;
            foreach ($visits as $visit) {
                fputcsv($file, [
                    $i++,
                    $visit->name,
                    $visit->address,
                    $visit->latitude . '/' . $visit->longitude, // adjust if different fields
                    $visit->type == 1 ? 'IN' : 'OUT',
                    \Carbon\Carbon::parse($visit->visit_date . ' ' . $visit->visit_time)->format('d-m-Y h:i a'),
                    $visit->total_time ?? '-'
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
