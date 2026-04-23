@extends('layouts.app')

@push('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ url('assets/css/plugins/select2/select2.min.css') }}" rel="stylesheet">
    <link href="{{ url('assets/css/plugins/select2/select2-bootstrap4.min.css') }}" rel="stylesheet">
@endpush

@section('content')
    <div class="row wrapper border-bottom white-bg page-heading">
        <div class="col-lg-10">
            <h2>Setting</h2>
        </div>
        <div class="col-lg-2">
        </div>
    </div>
    <div class="wrapper wrapper-content animated fadeInRight">
        <div class="row">
            <div class="col-lg-12">
                <div class="ibox">
                    <div class="ibox-title">
                        <h5>
                            Setting
                        </h5>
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
                                <form role="form" action="{{ route('setting.create') }}" method="post">
                                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                                    <div class="form-group">
                                        @if (Session::has('message'))
                                            <div class="alert alert-info" id="flash-message">
                                                {{ Session::get('message') }}
                                            </div>
                                            <script>
                                                // Wait for 2 seconds and then fade out the flash message
                                                setTimeout(function() {
                                                    document.getElementById('flash-message').style.display = 'none';
                                                }, 3000); // 2000 milliseconds = 2 seconds
                                            </script>
                                        @endif
                                        <label>Default End Time</label>
                                        @php
                                            $user = Auth::user();
                                            $setting = App\Models\Setting::where('id', 1)->first();
                                            $defaultEndTime = $setting && $setting->end_date ? $setting->end_date : '00:00';
                                        @endphp
                                        <input type="time" name="end_date" id="end_date" value="{{ $defaultEndTime }}"
                                            placeholder="Enter Default End Time" class="form-control">
                                        @if ($errors->has('end_date'))
                                            <p class="text-danger">{{ $errors->first('end_date') }}</p>
                                        @endif
                                    </div>
                                    <div class="form-group row mt-3">
                                        <div class="col-lg-12">
                                            <button class="btn btn-sm btn-custom float-right m-t-n-xs"
                                                type="submit"><strong>Submit</strong></button>
                                        </div>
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
    <script src="{{ url('assets/js/custom/setting.js') }}"></script>
@endpush
