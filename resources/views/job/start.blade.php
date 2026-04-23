@extends('layouts.app')

@push('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ url('assets/css/plugins/select2/select2.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/plugins/select2/select2-bootstrap4.min.css') }}" rel="stylesheet">
    <style>
        .part-search {
            top: 196.6px;
            left: 15px;
            display: block;
        }

        .part-search-item:focus,
        .part-search-item:hover {
            color: #fff;
            text-decoration: none;
            background-color: #1ab394;
        }
    </style>
@endpush

@php
    $from = '';
    if (isset($_GET['from']) && $_GET['from'] != null) {
        $from = 'manage';
    }
@endphp
@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Start a Job</h2>
        </div>
        <div class="col-lg-2">
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox ">
                    <div class="ibox-title">
                        <h5>Start a Job </h5>
                        <div class="ibox-tools">
                            <a class="collapse-link">
                                <i class="fa fa-chevron-up"></i>
                            </a>
                            <a class="close-link">
                                <i class="fa fa-times"></i>
                            </a>
                        </div>
                    </div>
                    @if (Session::has('message'))
                        <div class="alert alert-info">
                            {{ Session::get('message') }}
                        </div>
                    @endif

                    <div class="ibox-content">
                        <div class="form-group row">
                            <div class="col-md-2"></div>
                            <div class="col-md-8">
                                <form role="form" action="{{ route('job.create') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="hidden_from" id="hidden_from" value="{{ $from }}" />
                                    {{-- <div class="form-group">
                                        <label>
                                            <h4> What machine are you working at?</h4>
                                        </label>
                                        <select class="select2_demo_1 form-control" name="machinename">
                                            <!-- <select data-placeholder="Select a Job In Progress..." class="chosen-select" name="machinename" tabindex="2"> -->
                                            <option value="">-- Select Machine --</option>
                                            @foreach ($machines as $machine)
                                                <option value="{{ $machine->id }}">{{ $machine->machinename }}</option>
                                            @endforeach
                                        </select>
                                        @if ($errors->has('machinename'))
                                            <p class="text-danger">{{ $errors->first('machinename') }}</p>
                                        @endif
                                    </div> --}}
                                    <div class="form-group mt-5">
                                        <label>
                                            <h4> What part are you making?</h4>
                                        </label>
                                        <!--<select class="select2_demo_1 form-control" name="partnumber">-->
                                        <!-- <select data-placeholder="Select a Job In Progress..." class="chosen-select" name="partnumber" tabindex="2"> -->
                                        <!--<option value="">-- Select Part --</option>-->
                                        <!--    @foreach ($parts as $part)
    -->
                                        <!--        <option value="{{ $part->id }}">{{ $part->partnumber }} &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; {{ $part->description }}</option>-->
                                        <!--
    @endforeach-->
                                        <!--</select>-->
                                        <div classs="form-group">
                                            <input type="text" id="search" name="partnumber" placeholder="Search"
                                                class="form-control" />
                                        </div>
                                        <!-- <div classs="form-group">
                                                <input type="text" id="search-box" name="partnumber" placeholder="Search" class="form-control" />
                                                <div id="suggesstion-box"></div>
                                            </div> -->
                                        @if ($errors->has('partnumber'))
                                            <p class="text-danger">{{ $errors->first('partnumber') }}</p>
                                        @endif
                                    </div>
                                    <div class="form-group mt-4">
                                        <label>
                                            <h4>Work order number</h4>
                                        </label>
                                        <p class="text-muted small mb-2">Enter the 4–5 digit number; it is saved with prefix {{ \App\Models\Job::WORK_ORDER_PREFIX }}.</p>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text">{{ \App\Models\Job::WORK_ORDER_PREFIX }}</span>
                                            </div>
                                            <input type="text" name="work_order_suffix" value="{{ old('work_order_suffix') }}"
                                                class="form-control" inputmode="numeric" autocomplete="off"
                                                maxlength="5" placeholder="4–5 digits" />
                                        </div>
                                        @if ($errors->has('work_order_suffix'))
                                            <p class="text-danger">{{ $errors->first('work_order_suffix') }}</p>
                                        @endif
                                    </div>
                                    <div class="form-group mt-5">
                                        <button type="submit" class="btn btn-custom btn-lg btn-rounded btn-block">
                                            <h2> Start</h2>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ url('assets/js/plugins/select2/select2.full.min.js') }}"></script>
    <!--<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-3-typeahead/4.0.1/bootstrap3-typeahead.min.js"></script>-->
    <script src="{{ url('assets/js/bootstrap3-typeahead.js') }}"></script>
    <script>
        $(document).ready(function() {
            $('.chosen-select').chosen({
                width: "100%"
            });
            $(".select2_demo_1").select2({
                theme: 'bootstrap4',
            });
            $(".select2_demo_3").select2({
                theme: 'bootstrap4',
                placeholder: "Select a state",
                allowClear: true
            });
        })
    </script>
    <script type="text/javascript">
        var route = "{{ route('job.autocomplete-search') }}";
        $('#search').typeahead({
            source: function(query, process) {
                return $.get(route, {
                    query: query
                }, function(data) {
                    return process(data);
                });
            }
        });
        // AJAX call for autocomplete
        /*$(document).ready(function() {
                $("#search-box").keyup(function() {
                    $.ajax({
                        type: "GET",
                        url: route,
                        data: 'query=' + $(this).val(),
                        beforeSend: function() {
                            $("#search-box").css("background", "#FFF");
                        },
                        success: function(data) {
                            $("#suggesstion-box").show();
                            var response = '';
                            if (data.length > 0) {
                                response += '<ul id="part-search-list" class="typeahead dropdown-menu part-search" role="listbox">';
                            }
                            for (var i = 0; i < data.length;i++) {
                                response += '<li class="dropdown-item part-search-item" style="cursor: pointer;">'+data[i]+'</li>';
                            }
                            $("#suggesstion-box").html(response);
                            $("#search-box").css("background", "#FFF");
                        }
                    });
                });
            });
            //li item on click event
            $(document).on('click','#part-search-list li',function(){
                var listVal = $(this).text();
                if (listVal != undefined && listVal != "") {
                    $("#search-box").val($(this).text());
        	        $("#suggesstion-box").hide();
                }
            })*/
    </script>
@endpush
