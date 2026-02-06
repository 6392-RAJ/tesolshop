@extends('admin.newlayout.layout',['breadcom'=>['Certificates','Certificates lists']])
@section('title')
    {{ trans('Admin Panel -     Certificates lists') }}
@endsection
@section('page')
                <div class="section-body">
                        <section class="card">
        <header class="card-header">
            <div class="panel-actions">
                <a href="#" class="panel-action panel-action-toggle" data-panel-toggle></a>
                <a href="#" class="panel-action panel-action-dismiss" data-panel-dismiss></a>
            </div>

            <h2 class="panel-title">Filter Items</h2>
        </header>
        <div class="card-body">
            <form>
                <div class="row">
                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="text-center form-control text-left"  name="student_name" placeholder="Student Name" @if(isset($s_name)) value="{{$s_name}}" @endif>
                        </div>
                    </div>
                    <!--<div class="col-md-3">
                        <div class="input-group">
                            <input type="text" class="text-center form-control text-left" value="" name="instructor" placeholder="Instructor Name">
                        </div>
                    </div>-->

                    <div class="col-md-5">
                        <div class="input-group">
                            <input type="text" class="text-center form-control text-left"  name="quiz_name" placeholder="Quiz Name" @if(isset($q_name)) value="{{$q_name}}" @endif>
                        </div>
                    </div>

                    <div class="col-md-2">
                        <div class="form-group">
                            <input type="submit" class="text-center btn btn-primary w-100" value="Filter Items">
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </section>
    <div class="h-10"></div>
    <section class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-none" id="datatable-details">
                    <thead>
                    <tr>
                        <th class="text-center" width="30">#</th>
                        <th>Name</th>
                        <th class="text-center">Student</th>
                        <!--<th class="text-center">Instructor</th>-->
                        <th class="text-center">Grades</th>
                        <th class="text-center">Time &amp; Date</th>
                        <th class="text-center" width="100">Controls</th>
                    </tr>
                    </thead>
                    <tbody>
						@foreach($certificates as $certificate)
							<tr>
								<td class="text-center">{{$certificate->id}}</td>
								<td>
								{{$certificate->quiz->name}}
									<small class="d-block">@if(!empty($certificate->quiz->content)) ({{ $certificate->quiz->content->title }}) @else (N/A) @endif</small>
								</td>
								<td class="text-center">{{$certificate->student->name}}</td>
								<!--<td class="text-center">Alex Cook</td>-->
								<td class="text-center">{{$certificate->quiz_result->user_grade}}</td>
								<td class="text-center">{{ date('d F Y : H:i',$certificate->created_at) }}</td>
								<td class="text-center">
									<a href="{{url('/')}}/admin/certificates/{{$certificate->id}}/download" data-toggle="tooltip" title="Download">
										<i class="fa fa-download" aria-hidden="true"></i>
									</a>

								</td>
							</tr>
                        @endforeach
                       
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer text-center">
            
        </div>
    </section>
                </div>
  @endsection  