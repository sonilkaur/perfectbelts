@extends('layouts.master')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <ol class="breadcrumb m-0 align-items-center">
                        <li class="breadcrumb-item home-icon"><a href="{!! route('admin.dashboard') !!}"><i
                                    class="ri-home-4-line f-18"></i></a></li>
                        <li class="breadcrumb-item active">Visits</li>
                    </ol>
                </div>

            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif
                    <div class="card-header card-header-top card-header--2 px-0 pt-0">
                        <div class="card-header-title">
                            <h4>Visits</h4>
                        </div>
                        <div class="d-inline-flex">
                            {{-- <a href="{!! route('visits.create') !!}" class="align-items-center btn btn-primary">
                                <i data-feather="plus"></i>{!! __('common.add') !!}
                            </a> --}}
                        </div>
                    </div>
                    <form method="GET" id="ajaxFilter" action="{{ route('visits.paginate') }}">
                        <div class="row g-2 align-items-end mb-3">
                            <!-- User -->
                            @if (parentId() < 1)
                                <div class="col-md-2">
                                    <label for="user_id" class="form-label">User</label>

                                    {!! Form::select('user_id', $users, request('user_id'), [
                                        'class' => 'form-control __select2',
                                    ]) !!}
                                </div>
                            @endif

                            <!-- Visit Type -->
                            <div class="col-md-2">
                                <label for="type" class="form-label">Visit Type</label>
                                <select class="form-control" name="type" id="type">
                                    <option value="">All</option>
                                    <option value="1" {{ request('type') == 1 ? 'selected' : '' }}>IN</option>
                                    <option value="2" {{ request('type') == 2 ? 'selected' : '' }}>OUT</option>
                                </select>
                            </div>

                            <!-- Start Date -->
                            <div class="col-md-2">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control" name="start_date" id="start_date"
                                    value="{{ request('start_date') }}">
                            </div>

                            <!-- End Date -->
                            <div class="col-md-2">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control" name="end_date" id="end_date"
                                    value="{{ request('end_date') }}">
                            </div>

                            <!-- Filter -->
                            <div class="col-12 col-md-1 mt-2 mt-md-0">
                                <button type="submit" class="btn btn-primary w-100">Filter</button>
                            </div>

                            <!-- Reset -->
                            <div class="col-12 col-md-1 mt-2 mt-md-0">
                                <a href="{{ route('visits.index') }}" class="btn btn-primary w-100">Reset</a>
                            </div>

                            <!-- Download -->
                            <div class="col-12 col-md-2 mt-2 mt-md-0">
                                <a href="{!! route('visits.download') !!}"> <button type="button" class="btn btn-success w-100">
                                        Download CSV
                                    </button></a>
                            </div>
                        </div>
                    </form>

                    <div>

                        <div class="table_filters">
                            <div class="limit_filter">
                                {!! Form::select('limit', paginationLimitOptions(), defaultPerPage(), ['id' => 'pagination_limit']) !!}
                            </div>
                            <div class="search_filter">
                                {!! Form::text('search', null, [
                                    'id' => 'keyword_search',
                                    'class' => 'form-control',
                                    'placeholder' => __('common.search') . '...',
                                ]) !!}
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table id="paginateTable" data-default='1' data-url="{{ route('visits.paginate') }}"
                                class="table table-bordered table-striped ">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
    </div>
@endsection
