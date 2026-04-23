@extends('layouts.app')
@push('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ url('assets/css/plugins/dataTables/datatables.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/plugins/datapicker/datepicker3.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/plugins/dataTables/datatables.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/plugins/jasny/jasny-bootstrap.min.css') }}" rel="stylesheet">
    <style>
        .color {
            background-color: rgba(0, 0, 0, .05);
        }

        .upload-btn-right {
            padding-top: 27px;
        }
    </style>
@endpush
@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Upload Timesheet Report</h2>
        </div>
        <div class="col-lg-2">
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox ">
                    <div class="ibox-title">
                        <h5>Upload Timesheet Report</h5>
                        <div class="ibox-tools">
                            <a class="collapse-link">
                                <i class="fa fa-chevron-up"></i>
                            </a>
                            <a class="close-link">
                                <i class="fa fa-times"></i>
                            </a>
                        </div>
                    </div>
                    <div class="ibox-content">

                            <div class="alert alert-success d-none" id="success">

                            </div>



                            <div class="alert alert-danger d-none" id="danger">

                            </div>


                        <div class="row">
                            <div class="form-group col-xl-3 col-lg-6 col-md-6" id="data_1">
                                <label class="font-normal">From Date</label>
                                <div class="input-group date">
                                    <input id="from_date" autocomplete="off" type="text" class="form-control"
                                        value=""><span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                </div>
                            </div>
                            <div class="form-group col-xl-3 col-lg-6 col-md-6" id="data_1">
                                <label class="font-normal">To Date</label>
                                <div class="input-group date">
                                    <input id="to_date" autocomplete="off" type="text" class="form-control"
                                        value=""><span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                </div>
                            </div>
                            <div class="form-group col-xl-3 col-lg-6 col-md-6">
                                <div class="fileinput fileinput-new w-100" data-provides="fileinput">
                                    <label class="font-normal">Upload File</label>
                                    <div class="input-group file">
                                        <input type="file" name="file" id="file">
                                    </div>
                                    <span class="fileinput-filename"></span>
                                </div>
                            </div>

                            <div class="form-group col-xl-3 col-lg-6 col-md-6 upload-btn-right">
                                <button class="btn btn-primary" id="upload">Upload</button>
                            </div>

                            <div class="form-group col-xl-3 col-lg-6 col-md-6">
                                <button class="btn btn-primary" id="search">Search</button>
                            </div>
                        </div>
                        <div class="row">
                            <div id="validationMessage" class="text-danger col-12"></div>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover dataTables-example">
                                <thead>
                                    <tr>
                                        <th>From Date</th>
                                        <th>To Date</th>
                                        <th>Employee Number</th>
                                        <th>First Name</th>
                                        <th>Last Name</th>
                                        <th>Pay Type Name</th>
                                        <th>Regular Hours</th>
                                        <th>OT1 Hours</th>
                                        <th>Paid Hours</th>
                                        <th>Unpaid Hours</th>
                                    </tr>
                                </thead>
                                <tbody id="result">
                                    @foreach ($employeeData as $data)
                                        <tr class="gradeX">
                                            <td>{{ $data['from_date'] }}</td>
                                            <td>{{ $data['to_date'] }}</td>
                                            <td>{{ $data['emp_number'] }}</td>
                                            <td>{{ $data['first_name'] }}</td>
                                            <td>{{ $data['last_name'] }}</td>
                                            <td>{{ $data['pay_type_name'] }}</td>
                                            <td>{{ $data['regular_hours'] }}</td>
                                            <td>{{ $data['ot1_hours'] }}</td>
                                            <td>{{ $data['paid_hours'] }}</td>
                                            <td>{{ $data['unpaid_hours'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="{{ url('assets/js/plugins/dataTables/datatables.min.js') }}"></script>
    <script src="{{ url('assets/js/plugins/dataTables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ url('assets/js/plugins/datapicker/bootstrap-datepicker.js') }}"></script>
    <script>
        var url_uploadTimesheet = '{{ route('upload.uploadTimesheet') }}';
        var url_SearchTimesheetData = '{{ route('upload.SearchTimesheetData') }}';
    </script>
    <script src="{{ url('assets/js/custom/StandardTi.js') }}"></script>
@endpush
