<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class LoginController extends Controller
{
    //
    /**
     * This method is used to set the default admin configuration in constructor
     * @author Sonil Kaur
     * @created 29-10-2024 9:45 AM
     */
    public function __construct()
    {
        config(['auth.defaults.guard' => 'admin']);
    }

    /**
     * This method is used to get the admin login page from resources
     * @author Sonil Kaur
     * @created 29-10-2024 9:45 AM
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (Auth::check()) {
            // The user is logged in...
            return redirect()->route('admin.dashboard');
        }
        return view('login');
    }
    /**
     * This method is used to authenticate the admin details
     * @author Sonil Kaur
     * @created 29-10-2024 9:45 AM
     * @param Request $request
     * @return \Illuminate\Http\Response|String
     */
    public function authenticate(Request $request)
    {
        // $inputs = ['email' => $request->email, 'password' => md5($request->password), 'status' => '1'];
        $inputs = $request->all();
        $validator = validator($inputs, [
            'email' => 'required|email',
            'password' => 'required',
        ]);
        if ($validator->fails()) {
            return  validationResponse(false, 207, $validator->getMessageBag(), '', 1);
        }
        $filter = ['email' => $request->email, 'password' => md5($request->password)];
        $result = (new Admin)->auth($filter);
        if (is_object($result)) {
            $adminId = $result->id;
            if (Auth::loginUsingId($adminId)) {
                //only for users level
                if (!empty($result->parent_id) && $result->parent_id > 0) {
                    $deviceId = $request->input('device_id'); // from FingerprintJS
                    $deviceToken = $request->cookie('device_token');
                    if (!$result->device_token) {
                        $newToken = Str::uuid()->toString();

                        (new Admin)->store([
                            'device_id'    => $deviceId,
                            'device_token' => $newToken,
                            'device_name'  => $request->userAgent(),
                            'last_login_at' => now(),
                        ], $adminId);

                        cookie()->queue('device_token', $newToken, 60 * 24 * 365); // 1 year cookie
                    } else {
                        // Already has device bound
                        if ($result->device_token !== $deviceToken || $result->device_id !== $deviceId) {
                            Auth::logout();
                            return validationResponse(false, 206, 'This account is locked to another device.');
                        }
                        (new Admin)->store(['last_login_at' => now()], $adminId);
                    }
                }
                //save the taxes in session
                $sessionVars = [
                    'is_admin' => true,
                    'admin_id' => $adminId,
                    'admin_name' => $result->name ?? '',
                    'parent_id' => $result->parent_id
                ];
                session($sessionVars);
                $request->session()->regenerate();
                $message = __('login.login_success');
                $route = 'admin.dashboard';
                return  validationResponse(true, 200, $message, route($route));
            }
        }
        return validationResponse(false, 206,  __('login.failed'));
    }
    /**
     * This method is used to logout (if already login)
     * @author Sonil Kaur
     * @created 29-10-2024 9:45 AM
     * @return \Illuminate\Http\Response
     */
    public function logout()
    {
        Auth::logout();
        \Session::flush();
        return  redirect('/')->with('success', __('login.logout_success'));
    }
    /**
     * This method is used to show forget password page
     * @author Sonil Kaur
     * @created 29-10-2024 06:08 PM
     * @return \Illuminate\Http\Response
     */
    public function forgetPassword()
    {
        return view('forget-password');
    }
    /**
     * Method to send the verification email otp
     * @author Sonil Kaur
     * @created 27/09/2023 10:27
     * @return array
     * @param $companyId
     */
    function sendVerificationEmail(Request $request)
    {
        $inputs = $request->all();
        $validator = validator($inputs, [
            'email' => 'required|email',
        ]);
        if ($validator->fails()) {
            return  validationResponse(false, 207, $validator->getMessageBag(), '', 1);
        }
        $filter = ['email' => $request->email];
        $result = (new Admin)->auth($filter);
        if (!is_object($result)) {
            return validationResponse(false, 206,  __('login.user_not_found'));
        }
        $otp = mt_rand(111111, 999999);
        $subject = __('login.forget_pasword');
        $data = [
            'user' => $result,
            'otp' => $otp
        ];
        dd(sendMail('email-template', $data, $subject, $result->email));
        $update = [
            'otp' => $otp
        ];
        $email = $result->email;
        (new Admin)->store($update, $result->id);
        session(['verify_email' => $email]);
    }
    public function forgetPasswordProcess(Request $request)
    {
        $inputs = $request->all();
        $otpStep = $inputs['otp_step'] ?? false;
        $resetPass = $inputs['reset_step'] ?? false;
        $otp = $inputs['otp'] ?? "";
        // verify otp step
        try {
            if ($otpStep) {
                $validator = validator($inputs, [
                    'otp' => 'required',
                ]);
                if ($validator->fails()) {
                    return  validationResponse(false, 207, $validator->getMessageBag(), '', 1);
                }

                $search = [
                    'otp' => $otp,
                    'email' => $inputs['email'] ?? "",
                ];
                $result = (new Admin)->auth($search);
                if (!is_object($result)) {
                    return response()->json(['status' => 206, 'message' => __('login.invalid_otp')]);
                }
                return  json_encode([
                    'status' => 200,
                    'message' => __('login.otp_success'),
                    'action' => 'reset_password',
                    'otp' => $otp,
                    'admin_id' => $result->id
                ]);
            }

            if ($resetPass) {
                $validator = validator($inputs, [
                    'new_password' => 'min:6|required_with:password_confirmation|same:password_confirmation',
                    'password_confirmation' => 'min:6'
                ]);
                if ($validator->fails()) {
                    return  validationResponse(false, 207, $validator->getMessageBag(), '', 1);
                }
                $filterPass = [
                    'email' => $inputs['email'],
                    'otp' => $inputs['otp'],
                ];
                $result = (new Admin)->auth($filterPass);
                if (!is_object($result)) {
                    return validationResponse(false, 206, __('message.server_error'));
                }
                $adminId = $result->id;
                $update = [
                    'otp' => '',
                    'password' => md5($inputs['new_password']),
                ];
                (new Admin)->store($update, $adminId);
                $message = __('login.pass_reset');
                return validationResponse(true, 200, $message, route('admin.login'));
            }
            $validator = validator($inputs, [
                'email' => 'required|email',
            ]);
            if ($validator->fails()) {
                return  validationResponse(false, 207, $validator->getMessageBag(), '', 1);
            }
            $filter = [
                'email' => $inputs['email'],
            ];
            $result = (new Admin)->auth($filter);
            if (!is_object($result)) {
                return response()->json(['status' => 206, 'message' => __('login.user_not_found')]);
            }
            $otp = mt_rand(111111, 999999);
            $subject = __('login.forget_password');
            $data = [
                'user' => $result,
                'otp' => $otp
            ];
            sendMail('layouts.email-template', $data, $subject, $result->email);
            $update = [
                'otp' => $otp
            ];
            (new Admin)->store($update, $result->id);
            return  json_encode(['status' => 200, 'message' => __('login.email_sent'), 'action' => 'forget_password']);
        } catch (\Exception $exception) {
            return validationResponse(false, 206, __('message.server_error') . exception($exception));
        }
    }
}
