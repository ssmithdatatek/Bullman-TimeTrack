@extends('layouts.app')

@push('styles')
<meta name="csrf-token" content="{{ csrf_token() }}">
<!--<link href="{{ url('assets/css/plugins/switchery/switchery.css') }}" rel="stylesheet">-->
<link href="{{ url('assets/css/plugins/dataTables/datatables.min.css') }}" rel="stylesheet">
<link href="{{ url('assets/css/plugins/sweetalert/sweetalert.css') }}" rel="stylesheet">
<link href="{{ url('assets/css/plugins/datetimepicker/bootstrap-datetimepicker.min.css') }}" rel="stylesheet">
<link href="{{ url('assets/css/plugins/datetimepicker/font-awesome.css') }}" rel="stylesheet">
<style>
    .job-error{
        margin-left: 0px;
        margin-top: 10px;
    }
    .timer-error{
        margin-left: 5px;
        margin-top: 5px;
    }
</style>
@endpush

@section('content')
<div class="row wrapper border-bottom white-bg page-heading">
    <div class="col-lg-10">
        <h2>Edit a Job</h2>
    </div>
    <div class="col-lg-2">
    </div>
</div>
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox ">
                <div class="ibox-title">
                    <h5>Edit a Job </h5>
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
                    <div class="form-group row">
                        <div class="col-md-2"></div>
                        <div class="col-md-8">
                            <form role="form" action="{{ route('job.edit') }}" method="post">
                                @csrf

                                <input type="hidden" name="job" value="{{ $job->id }}">
                                <div class="form-group mt-3">
                                    {{-- <h2 class="d-inline">Work Cell : </h2> --}}
                                    {{-- <h2 class="float-right">{{ $job->machine->workcell }}</h2> --}}
                                </div>
                                <div class="form-group mt-3">
                                    <h2 class="d-inline">Part Number : </h2>
                                    <h2 class="float-right">{{ $job->part->partnumber }}</h2>
                                </div>
                                <div class="form-group mt-3">
                                    <h2 class="d-inline">Total Time for Job : </h2>
                                    <h2 class="float-right">{{ $total_time }}</h2>
                                </div>
                                @if($job->active == 'No')
                                <div class="parts">
                                    <div class="form-group row mt-3">
                                        <h2 class="col-9 d-inline">How many good parts were made? </h2>
                                        <div class="col-3">
                                            <input type="number" id="good" name="good" placeholder="0" id="exampleInputEmail2" class="form-control float-right" value="{{$job->qty_good}}">
                                            @if($errors->has('good'))
                                                <p class="text-danger">{{ $errors->first('good') }}</p>
                                            @endif
                                    </div>
                                    </div>
                                    <div class="form-group row mt-3">
                                        <h2 class="col-9  d-inline">How many scrap / bad parts? </h2>
                                        <div class="col-3">
                                            <input type="number" name="bad" placeholder="0" value="{{$job->qty_bad}}" id="exampleInputEmail2" class="form-control float-right">
                                        </div>
                                    </div>
                                    <div class="form-group row mt-3">
                                        <h2 class="col-9  d-inline">Notes: </h2>
                                    </div>
                                    <div class="form-group row mt-3">
                                        <div class="col-12">
                                            <textarea class="form-control float-right" name="notes" id="notes" id="notes" cols="30" rows="3"
                                                placeholder="Add Note Here....">{{$job->notes}}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="form-group mt-5">
                                    <!-- <button class="btn btn-success btn-lg btn-rounded btn-block" type="submit"><h2> Update Job</h2></button> -->
                                    <button class="btn btn-custom btn-sm" type="submit">Update</button>
                                    <a class="btn btn-white btn-sm" href="{{ route('job.process') }}">Cancel</a>

                                    @if($errors->has('job_error'))
                                        <p class="text-danger job-error">{{ $errors->first('job_error') }}</p>
                                    @endif

                                </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- each entry of time tracking  -->
<div class="wrapper wrapper-content animated fadeInRight">
    <div class="row">
        <div class="col-lg-12">
            <div class="ibox ">
                <div class="ibox-title">
                    <h5>Time Tracking History of Job </h5>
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
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover dataTables-example">
                            <thead>
                                <tr>
                                    <th>User Name</th>
                                    <th>Machine</th>
                                    <th>Timer Start</th>
                                    <th>Timer Stop</th>
                                    <th>Notes</th>
                                    <th class="notexport">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($job_details as $job)

                                <tr class="gradeX">
                                    <td>{{ $job->user->name }}</td>
                                    <td>{{ $job->machine_name }}</td>
                                    <td>
                                        {{ $job->start_date }}
                                    </td>
                                    <td>
                                        {{ (isset($job->end_date) && $job->end_date != NULL) ? $job->end_date : "" }}
                                    </td>
                                    <td>
                                        {{ $job->notes }}
                                    </td>
                                    <td>
                                        <button class="btn btn-warning btn-sm edit" data-value="{{ $job }}"><i class="fa fa-edit"></i> Edit</button>

                                        <button class="btn btn-danger btn-sm delete" data-value="{{ $job->id }}"><i class="fa fa-check-square-o"></i> Delete</button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="modal" tabindex="-1" role="dialog" id="timerModal" data-backdrop="static" data-keyboard="false">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Update Timer</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form role="form">
                                        @csrf

                                        <input type="hidden" name="id" id="detail-id">
                                        <div class="form-group row mt-3">
                                            <h2 class="col-6 d-inline">User Name </h2>
                                            <div class="col-6">
                                                <label id="user-name"></label>
                                            </div>
                                        </div>
                                        <div class="form-group row mt-3">
                                            <h2 class="col-6 d-inline">Timer Start </h2>
                                            <div class="input-group date" id="datetimepicker1">
                                                <input type="text" value="" class="form-control" name="datetimepicker1"/>
                                                <div class="input-group-addon input-group-append">
                                                    <div class="input-group-text">
                                                        <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="text-danger timer-error" id="timer_start_error"></p>
                                        </div>
                                        <div class="form-group row mt-3">
                                            <h2 class="col-6 d-inline">Timer Stop </h2>
                                            <div class="input-group date" id="datetimepicker2">
                                                <input type="text" value="" class="form-control" name="datetimepicker2"/>
                                                <div class="input-group-addon input-group-append">
                                                    <div class="input-group-text">
                                                        <i class="glyphicon glyphicon-calendar fa fa-calendar"></i>
                                                    </div>
                                                </div>
                                            </div>
                                            <p class="text-danger timer-error" id="timer_stop_error"></p>
                                        </div>
                                        <div class="form-group row mt-3">
                                            <h2 class="col-12 d-inline">Notes </h2>
                                            <div class="input-group notes">
                                                <textarea class="form-control" id="notesedit" name="notesedit" cols="30" rows="5"></textarea>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="save-detail">Save changes</button>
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

@push('scripts')
<!--<script src="{{ url('assets/js/plugins/switchery/switchery.js') }}"></script>-->
<script src="{{ url('assets/js/plugins/dataTables/datatables.min.js') }}"></script>
<script src="{{ url('assets/js/plugins/dataTables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ url('assets/js/plugins/sweetalert/sweetalert.min.js') }}"></script>
<script src="{{ url('assets/js/custom/editjob.js') }}"></script>
<script src="{{ url('assets/js/plugins/datetimepicker/moment.min.js') }}"></script>
<script src="{{ url('assets/js/plugins/datetimepicker/bootstrap-datetimepicker.min.js') }}"></script>
<script>
    var url_del = '{{ route("job.delete") }}';
    $(document).ready(function(){
        $('.chosen-select').chosen({width: "100%"});
    })
    var url_update_detail = "{{ route('job.updatedetail') }}";
</script>

@endpush
