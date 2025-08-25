@extends('layouts.master')
@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box">
                    <ol class="breadcrumb m-0 align-items-center">
                        <li class="breadcrumb-item home-icon"><a href="{!! route('admin.dashboard') !!}"><i
                                    class="ri-home-4-line f-18"></i></a></li>
                        <li class="breadcrumb-item active">Users</li>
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
                            <h4>Users</h4>
                        </div>
                        @if (auth()->user()->hasPermission(1))
                            <div class="d-inline-flex">
                                <a href="{!! route('users.create') !!}" class="align-items-center btn btn-primary">
                                    <i data-feather="plus"></i>{!! __('common.add') !!}
                                </a>
                            </div>
                        @endif
                    </div>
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
                            <table id="paginateTable" data-url="{{ route('users.paginate') }}"
                                class="table table-bordered table-striped">
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
@endsection
