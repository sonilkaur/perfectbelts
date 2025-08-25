@extends('layouts.master')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <ol class="breadcrumb m-0 align-items-center">
                        <li class="breadcrumb-item home-icon"><a href="{!! route('admin.dashboard') !!}"><i
                                    class="ri-home-4-line f-18"></i></a></li>
                        <li class="breadcrumb-item"><a href="{!! route('visits.index') !!}">Visits</a></li>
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
                                <h4>{!! $edit == true ? __('common.edit') : __('common.add') . ' Visit' !!}</h4>
                            </div>
                        </div>
                        <div class="error-msg font-14 mt-2"></div>
                        <div class="row">


                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    <?php
                                    
                                    $type = isset($_GET['type']) ? $_GET['type'] : $data->type ?? 1;
                                    ?>
                                    {!! Form::label('visit', 'Visit Type', ['class' => 'form-label-title']) !!}
                                    {!! Form::select('type', visitType(), $type, [
                                        'class' => 'form-control __select2_change',
                                        'disabled' => true,
                                    ]) !!}
                                    <input type="hidden" name="type" value="{{ $type }}">
                                </div>
                            </div>
                            @if ((int) session('parent_id') == 0)
                                <div class="col-sm-6">
                                    <div class="custom-field position-relative">
                                        {!! Form::label('user_id', 'User', ['class' => 'form-label-title']) !!}
                                        {!! Form::select('user_id', $users, $data->user_id ?? '', [
                                            'class' => 'form-control __select2',
                                        ]) !!}
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    {!! Form::label('visit_date', 'Visit Date', ['class' => 'form-label-title']) !!}
                                    <?php
                                    $date = date('Y-m-d');
                                    $time = date('H:i');
                                    if (isset($data->visit_date)) {
                                        $date = date('Y-m-d', strtotime($data->visit_date));
                                        $time = date('H:i', strtotime($data->visit_time));
                                    }
                                    ?>
                                    <input type="date" id="visit_date" name="visit_date" class="form-control"
                                        value="{{ $date }}" required>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    {!! Form::label('visit_time', 'Visit Time', ['class' => 'form-label-title']) !!}
                                    <input type="time" id="visit_time" name="visit_time" class="form-control"
                                        value="{{ $time }}" required>

                                </div>
                            </div>

                        </div>
                        <div class="row">
                            <div class="col-sm-3">
                                <div class="custom-field position-relative">
                                    {!! Form::label('latitude', 'Latitude', ['class' => 'form-label-title']) !!}
                                    {!! Form::text('latitude', $data->latitude ?? null, ['id' => 'latitude', 'class' => 'form-control', 'readonly']) !!}
                                </div>
                            </div>
                            <div class="col-sm-3">
                                <div class="custom-field position-relative">
                                    {!! Form::label('longitude', 'Longitude', ['class' => 'form-label-title']) !!}
                                    {!! Form::text('longitude', $data->longitude ?? null, [
                                        'id' => 'longitude',
                                        'class' => 'form-control',
                                        'readonly',
                                    ]) !!}
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    {!! Form::label('address', 'Address', ['class' => 'form-label-title']) !!}
                                    {!! Form::text('address', $data->address ?? null, ['id' => 'address', 'class' => 'form-control', 'readonly']) !!}
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    {!! Form::label('company_name', 'Company Name', ['class' => 'form-label-title']) !!}
                                    {{ Form::text('company_name', $data->company_name ?? null, ['class' => 'form-control custom-input']) }}

                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="custom-field position-relative">
                                    {!! Form::label('status', __('client.status'), ['class' => 'form-label-title']) !!}
                                    {!! Form::select('status', clientStatus(), null, [
                                        'class' => 'form-control __select2_change',
                                    ]) !!}
                                </div>
                            </div>

                        </div>

                        <div class="row">
                            <div class="col-sm-12">
                                <div class="custom-field position-relative">
                                    {!! Form::label('notes', 'Discussion Notes', ['class' => 'form-label-title']) !!}
                                    {!! Form::textarea('notes', $data->notes ?? null, [
                                        'class' => 'form-control __select2_change',
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                        @if ($data->id)
                            @method('PUT')
                        @endif
                        {{ Form::submit(__('common.submit'), ['class' => 'btn btn-secondary mt-3 mb-3 float-end']) }}
                        {!! Form::close() !!}
                    </div>
                </div>
            </div>
            <script>
                navigator.geolocation.getCurrentPosition(function(position) {
                    console.log(position);
                    document.getElementById('latitude').value = position.coords.latitude;
                    document.getElementById('longitude').value = position.coords.longitude;

                    fetch(
                            `https://nominatim.openstreetmap.org/reverse?format=json&lat=${position.coords.latitude}&lon=${position.coords.longitude}&accept-language=en`
                        )
                        .then(res => res.json())
                        .then(data => {
                            document.getElementById('address').value = data.display_name;
                        });
                });
            </script>
        @endsection
