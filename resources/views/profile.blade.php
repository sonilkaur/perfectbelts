@extends('layouts.master')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <ol class="breadcrumb m-0 align-items-center">
                    <li class="breadcrumb-item home-icon"><a href="{!! route('admin.dashboard')!!}"><i class="ri-home-4-line f-18"></i></a></li>
                    <li class="breadcrumb-item active">{!!  __('dashboard.profile')  !!} </li>
                </ol>
            </div>

        </div>
    </div>
</div>
<div class="container-fluid">
<div class="row">
    <div class="col-12 p-0">
           {{ Form::open(array('route' => $route, 'method' => 'POST','class' => 'theme-form theme-form-2 mega-form','id' => 'ajaxSave','files' => true));}}
          
           <div class="card">
                <div class="card-body">
                <div class="card-header card-header-top card-header--2 px-0 pt-0">
                   <div class="card-header-title">
                        <h4>{!! __('dashboard.profile')!!}</h4>
                    </div>
                  </div>
                    <div class="error-msg font-14 mt-2"></div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="custom-field position-relative">
                                   {!! Form::label('name',__('client.name'), ['class' => 'form-label-title']) !!}
                                    {!! Form::text('name', $data->name ??null, ['class' => 'form-control']) !!}
                              </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="custom-field position-relative">
                                 {!! Form::label('email',__('client.email'), ['class' => 'form-label-title']) !!}
                                 {!! Form::email('email',  $data->email ??null, ['class' => 'form-control']) !!}
                              </div>
                        </div>
                    </div>  
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="custom-field position-relative">
                                   {!! Form::label('password',__('client.password'), ['class' => 'form-label-title']) !!}
                                   {{ Form::password('password', array('class' => 'form-control custom-input'));}}
                            
                                </div>
                        </div>
                         <div class="col-sm-6">
                            <div class="custom-field position-relative">
                                 {!! Form::label('phone',__('client.phone'), ['class' => 'form-label-title']) !!}
                                 {!! Form::text('phone', $data->phone ??'', ['class' => 'form-control']) !!}
                            </div>
                        </div>
                    </div> 
                      @if($data->id) @method('POST') @endif
                    {{ Form::submit(__('common.submit'), array('class' => 'btn btn-secondary mt-3 mb-3 float-end'));}}
                {!! Form::close() !!}
    </div>
</div>
</div>
@endsection