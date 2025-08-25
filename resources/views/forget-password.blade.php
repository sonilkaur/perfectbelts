<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="">
    <meta name="keywords"
        content="">
    <meta name="author" content="pixelstrap">
    <link rel="icon" href="{!! asset('assets/images/favicon.png')!!}" type="image/x-icon">
    <link rel="shortcut icon" href="{!! asset('assets/images/favicon.png')!!}" type="image/x-icon">
    <title>{!! __('login.admin_title') !!}</title>

    <!-- Google font-->
    <link
        href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap"
        rel="stylesheet">

    <!-- fontawesome css -->
    <link rel="stylesheet" type="text/css" href="{!! asset('assets/css/vendors/font-awesome.css')!!}">

    <!-- remixicon css -->
     <link rel="stylesheet" type="text/css" href="{!! asset('assets/css/remixicon.css')!!}">

    <!-- Bootstrap css-->
    <link rel="stylesheet" type="text/css" href="{!! asset('assets/css/bootstrap.min.css')!!}">

    <!-- App css -->
    <link rel="stylesheet" type="text/css" href="{!! asset('assets/css/style.css')!!}">
    <!-- Custom css -->
    <link rel="stylesheet" type="text/css" href="{!! asset('assets/css/custom-style.css') !!}">
    <link rel="stylesheet" type="text/css" href="{!! asset('assets/css/custom-responsive.css') !!}">
    <style>
        input:-webkit-autofill {
            -webkit-box-shadow:0 0 0 50px white inset; 
        }
        input:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0 50px white inset;
        }
        body{
            background-image: linear-gradient(45deg,#f4f4f4,#f1f1f1);
        }
        .logo{
            width: 60%;
            margin: auto;
        }
    </style>
</head>
<body>
<div class = "loader-overlay"><div class="loader-16"></div></div>
    <section class="login-page py-5 login-bg">
        <div class="container">
           <div class="row">
    <div class="col-md-8 m-auto col-lg-6">
        <div class="card login-detail py-5">
            <div class="card-header text-center">
                <div class="logo text-center mb-4">
                    <a href="{!! route('admin.login')!!}" data-bs-original-title="" title="">
                        <img class="img-fluid for-white" src="assets/images/logo/logo.png" alt="logo">
                    </a>
                </div>
            </div>
            <div class="card-body">

                     {{ Form::open(array('route' => 'admin.verify-email', 'method' => 'POST','id' => 'ajaxSave'));}}
                      <div class="error-msg font-14 mt-2"></div>
                     <div class="custom-field position-relative mb-4 cust-adlgfields _forget_pass_div">
                        <label class="form-label-title">{!! __('login.email') !!}
                        </label>
                        <div class="position-relative">
                              {{ Form::email('email','', array('placeholder' => __('login.email'),'class' => 'form-control custom-input'));}}
                            <img src="assets/images/icons/email.svg" alt="email">
                        </div>
                    </div>
                    <div class="custom-field position-relative mb-4 cust-adlgfields _otp_div" style="display: none">
                        <label class="form-label-title">{!! __('login.otp') !!}
                        </label>
                         {{ Form::hidden('otp_step',false);}}
                        <div class="position-relative">
                              {{ Form::text('otp', null,array('placeholder' =>  __('login.otp'),'class' => 'form-control custom-input'));}}
                            <img src="assets/images/icons/password.svg" alt="otp">
                        </div>
                    </div>
                    <div class="custom-field position-relative mb-4 cust-adlgfields _reset_pass_div" style="display: none">
                        <label class="form-label-title">{!! __('login.new_password') !!}
                        </label>
                           {{ Form::hidden('reset_step',false);}}
                        <div class="position-relative">
                              {{ Form::password('new_password', array('placeholder' =>  __('login.password'),'class' => 'form-control custom-input'));}}
                            <img src="assets/images/icons/password.svg" alt="password">
                        </div>
                    </div>
                    <div class="custom-field position-relative mb-4 cust-adlgfields _reset_pass_div" style="display: none">
                        <label class="form-label-title">{!! __('login.confirm_password') !!}
                        </label>
                        <div class="position-relative">
                              {{ Form::password('password_confirmation', array('placeholder' =>  __('login.password'),'class' => 'form-control custom-input'));}}
                            <img src="assets/images/icons/password.svg" alt="password">
                        </div>
                    </div>
                    <div class="mt-4">
                        {{ Form::submit(  __('login.submit'), array('class' => 'btn btn-yellow w-100'));}}
                    </div>
                     <div class="mt-4 text-center">
                        <a href = "{!! route('admin.login')!!}">{!!  __('login.click_login') !!}</a>
                    </div>
                 {{ Form::close(); }}
            </div>
        </div>
    </div>
</div>
        </div>
    </section>
     <div class="loader">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-body">
                    <p class="text-center">
                        <img src="{!! asset('/assets/images/loading.gif') !!}" />
                    </p>
                    <p class="text-center">Please wait...</p>
                </div>
            </div>
        </div>
    </div>

    <div class="back-drop"></div>
  <!-- latest js -->
    <script src="{!! asset('assets/js/jquery-3.6.0.min.js')!!}"></script>

    <!-- Bootstrap js -->
    <script src="{!! asset('assets/js/bootstrap/bootstrap.bundle.min.js')!!}"></script>
   
    <!-- Theme js -->
    <script src="{!! asset('assets/js/script.js')!!}"></script>
    <script>
            // method to handle the login form after validating the company
       // method to handle the login form after validating the company
        $(document).ajaxComplete(function(event, xhr, settings) {
              console.log('hiii');
            try {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                     console.log(response);
                    if(response.status == 200 && response.action && response.action == 'forget_password'){
                        $('._forget_pass_div').hide();
                        $('._otp_div').show();
                        $('[name="otp_step"]').val(true);
                    }
                    if(response.status == 200 && response.action && response.action == 'reset_password'){
                        $('._otp_div').hide();
                        $('._reset_pass_div').show();
                        $('[name="otp_step"]').remove();
                        $('[name="reset_step"]').val(true);
                    }
                } else if (xhr.status === 400) { }
            }catch (e){
                console.log(e)
            }
        });
    </script>

</body>
</html>