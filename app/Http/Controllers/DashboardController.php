<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    /**
     * Dashboard view
     * @author Sonil Kaur
     * @created 02-11-2024 10:00 AM
     */
    public function index()
    {
        return  redirect()->route('visits.index');
        // return view('dashboard');
    }
    /**
     * Get profile page
     * @author Sonil Kaur
     * @created 02-11-2024 10:00 AM
     * @param Request $request
     * @return Array
     */
    public function profile(Request $request)
    {
        $id = session('admin_id');
        $data = (new Admin)->find($id);
        $edit = true;
        $route = ['admin.update-profile', $id];
        return view('profile', compact('data', 'edit', 'route'));
    }
    /**
     * Update the specified resource in storage.
     * @author Sonil Kaur
     * @created 02-11-2024 10:00 AM
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Client  $client
     * @return \Illuminate\Http\Response
     */
    public function updateProfile(Request $request, $id)
    {
        $inputs = $request->all();
        $validator =   (new Admin)->validate($inputs, $id);
        if ($validator->fails()) {
            return  validationResponse(false, 207, $validator->getMessageBag(), '', 2);
        }

        try {
            \DB::beginTransaction();
            if (!empty($inputs['password'])) {
                $inputs['password'] = md5($inputs['password']);
            } else {
                unset($inputs['password']);
            }
            (new Admin)->store($inputs, $id);
            \DB::commit();

            $messages = __('common.updated');

            return  validationResponse(true, 200, $messages, route('admin.profile'));
        } catch (\Exception $e) {
            \DB::rollBack();
            return validationResponse(false, 206,  __('common.server_error') . exception($e));
        }
    }
}
