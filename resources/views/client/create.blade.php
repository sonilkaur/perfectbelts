@extends('layouts.master')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <ol class="breadcrumb m-0 align-items-center">
                        <li class="breadcrumb-item home-icon"><a href="{!! route('admin.dashboard') !!}"><i
                                    class="ri-home-4-line f-18"></i></a></li>
                        <li class="breadcrumb-item"><a href="{!! route('users.index') !!}">Users</a></li>
                        <li class="breadcrumb-item active">{!! $edit == true ? __('common.edit') : __('common.add') !!} </li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 p-0">
                {{ Form::open(['route' => $route, 'method' => 'POST', 'class' => 'theme-form theme-form-2 mega-form', 'id' => 'ajaxSave', 'files' => true]) }}

                <div class="card">
                    <div class="card-body">
                        <div class="card-header card-header-top card-header--2 px-0 pt-0">
                            <div class="card-header-title">
                                <h4>{!! $edit == true ? __('common.edit') : __('common.add') . ' User' !!}</h4>
                            </div>
                            @if ($edit)
                                <div class="d-inline-flex">
                                    <a href="{!! route('users.reset-login', $data->id) !!}" class="align-items-center btn btn-primary">
                                        <i class="fa fa-spin"></i>Reset Device Login
                                    </a>
                                </div>
                            @endif

                        </div>
                        @if (session('status'))
                            <div class="alert alert-success">
                                {{ session('status') }}
                            </div>
                        @endif
                        <div class="error-msg font-14 mt-2"></div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    {!! Form::label('name', __('client.name'), ['class' => 'form-label-title']) !!}
                                    {!! Form::text('name', $data->name ?? null, ['class' => 'form-control']) !!}
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    {!! Form::label('email', __('client.email'), ['class' => 'form-label-title']) !!}
                                    {!! Form::email('email', $data->email ?? null, ['class' => 'form-control']) !!}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    {!! Form::label('phone', __('client.phone'), ['class' => 'form-label-title']) !!}
                                    {!! Form::text('phone', $data->phone ?? '', ['class' => 'form-control']) !!}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    {!! Form::label('Password', 'Password', ['class' => 'form-label-title']) !!}
                                    {!! Form::password('password', ['class' => 'form-control']) !!}
                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    {!! Form::label('designation', 'Designation', ['class' => 'form-label-title']) !!}
                                    {!! Form::text('designation', $data->designation ?? '', ['class' => 'form-control']) !!}
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    {!! Form::label('admin', 'Admin', ['class' => 'form-label-title']) !!}
                                    {!! Form::select('parent_id', $allUsers, $data->parent_id, [
                                        'class' => 'form-control select2',
                                    ]) !!}
                                </div>
                            </div>


                        </div>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="custom-field position-relative">
                                    {!! Form::label('description', 'Description', ['class' => 'form-label-title']) !!}
                                    {!! Form::textarea('description', $data->description ?? '', ['class' => 'form-control']) !!}
                                </div>
                            </div>

                        </div>
                        <div class="row mt-4 mb-4">
                            <div class="col-sm-12">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" name="status" type="checkbox" id="inlineCheckbox1"
                                        value="1" {!! $data->status == 1 ? 'checked' : '' !!}>
                                    <label class="form-check-label" for="inlineCheckbox1">Status</label>
                                </div>
                                <?php
                                $permission = $data->permission ?? [];
                                if (!empty($permission)) {
                                    $permission = explode(',', $permission);
                                }
                                ?>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" name="permission[]" type="checkbox" id="inlineCheckbox2"
                                        value="1" {!! in_array(1, $permission) ? 'checked' : '' !!}>
                                    <label class="form-check-label" for="inlineCheckbox2">Add/Edit User</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" name="permission[]" type="checkbox" id="inlineCheckbox3"
                                        value="2" {!! in_array(2, $permission) ? 'checked' : '' !!}>
                                    <label class="form-check-label" for="inlineCheckbox3">Add Visit</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" name="permission[]" type="checkbox" id="inlineCheckbox4"
                                        value="3" {!! in_array(3, $permission) ? 'checked' : '' !!}>
                                    <label class="form-check-label" for="inlineCheckbox4">Edit Visit</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" name="permission[]" type="checkbox" id="inlineCheckbox5"
                                        value="4" {!! in_array(4, $permission) ? 'checked' : '' !!}>
                                    <label class="form-check-label" for="inlineCheckbox5">Show All Users</label>
                                </div>
                            </div>
                        </div>



                        {{ Form::submit(__('common.submit'), ['class' => 'btn btn-secondary mb-3 float-end']) }}
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
        @endsection
