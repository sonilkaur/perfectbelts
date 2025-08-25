<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * @author Sonil Kaur
     * @created 02-11-2024 10:00 AM
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        return view('client.index');
    }

    /**
     * Show the form for creating a new resource.
     * @author Sonil Kaur
     * @created 02-11-2024 10:00 AM
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
        $edit = false;
        $route = 'users.store';
        $data = new Admin();
        $allUsers = $data->service(['only_admin' => 1]);
        return view('client.create', compact('edit', 'route', 'data', 'allUsers'));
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
        //  dd($inputs);
        $validator = (new Admin)->validate($inputs);
        if ($validator->fails()) {
            return  validationResponse(false, 207, $validator->getMessageBag(), '', 2);
        }
        // validation code end

        try {

            \DB::beginTransaction();
            $inputs['status'] = $inputs['status'] ?? 0;
            $inputs['password'] = md5($inputs['password']);
            $inputs['permission'] = !empty($inputs['permission']) ? implode(',', $inputs['permission']) : '';
            (new Admin)->store($inputs);
            \DB::commit();

            $messages = __('common.created');

            return  validationResponse(true, 200, $messages, route('users.index'));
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
        $data = (new Admin)->find($id);
        if (!is_object($data)) {
            return  redirect()->route('users.index')->with('error', __('common.not_found'));
        }
        $edit = true;
        $route = ['users.update', $id];
        $allUsers = $data->service(['only_admin' => 1]);
        return view('client.create', compact('data', 'route', 'edit', 'allUsers'));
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
        $validator = (new Admin)->validate($inputs, $id);
        if ($validator->fails()) {
            return  validationResponse(false, 207, $validator->getMessageBag(), '', 2);
        }
        $data = (new Admin)->find($id);
        // validation code end

        try {
            // feature image code start
            \DB::beginTransaction();
            $inputs['status'] = $inputs['status'] ?? 0;
            if (!empty($inputs['password'])) {
                $inputs['password'] = md5($inputs['password']);
            } else {
                unset($inputs['password']);
            }
            $inputs['permission'] = !empty($inputs['permission']) ? implode(',', $inputs['permission']) : '';
            (new Admin)->store($inputs, $id);
            \DB::commit();

            $messages = __('common.updated');

            return  validationResponse(true, 200, $messages, route('users.index'));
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
    public function drop($id, Admin $client)
    {
        $data = $client->find($id);
        if (!is_object($data)) {
            return validationResponse(false, 206, __('common.not-found'));
        }

        try {
            \DB::beginTransaction();
            $client->drop($id);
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
        $filterData = ['keyword' => $keyword, 'parent_id' => session('admin_id')];
        $filterData += $inputs;
        $limit = $request->limit ?? defaultPerPage();
        $sortOn = $request->sortBy ?? 1;
        $sortOrder = $request->sortOrder ?? 'asc';
        try {
            $data = (new Admin)->getUsers($filterData, $limit, $sortOn, $sortOrder);
            // dd($data);
            return view('client.client-data', compact('data'));
        } catch (\Exception $e) {
            return validationResponse(false, 206, __('common.server_error') . $e->getMessage());
        }
    }

    public function resetLogin($id)
    {
        $inputs = [
            'device_id'    => null,
            'device_token' => null,
            'device_name'  => null,
        ];
        (new Admin)->store($inputs, $id);

        return back()->with('status', 'Device reset. The user can now log in from a new device.');
    }
}
