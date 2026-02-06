@extends('admin.newlayout.layout',['breadcom'=>['Quizzes','Quizzes lists']])
@section('title')
    {{ trans('Admin Panel -     Quizzes lists') }}
@endsection
@section('page')

                <div class="section-body">
                        <a href="{{url('/')}}/admin/quizzes/excel" class="btn btn-primary">Export as xls</a>
                        <!--<a href="" class="btn btn-primary">Export Quiz</a>-->
                        <!--<form action="{{ route('import') }}" method="POST" enctype="multipart/form-data">
							@csrf
							<input type="file" name="file" class="form-control">
							<br>
							<button class="btn btn-success" style="float:left;">Import Quiz</button>
						</form>-->
						<a href="{{url('/')}}/admin/quizzes/new" class="btn btn-primary" style="float:right;"><i class="fa fa-plus px-10 mt-1" ></i> Create Quiz</a>
    <div class="h-10"></div>
    <section class="card">
			@if ($message = Session::get('success_msg'))  
			<div class="alert alert-success alert-block">  
				<button type="button" class="close" data-dismiss="alert">?</button>   
					<strong>{{ $message }}</strong>  
			</div>  
			@endif 
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped mb-none" id="datatable-details">
                    <thead>
                    <tr>
                        <th class="text-center" width="30">#</th>
                        <th>Name</th>
                        <!--<th class="text-center">Instructor</th>-->
                        <th class="text-center">Question count</th>
                        <th class="text-center">Students count</th>
                        <th class="text-center">Average grade</th>
                        <th class="text-center">Certificate</th>
                        <th class="text-center" width="50">Status</th>
                        <th class="text-center" width="100">Controls</th>
                    </tr>
                    </thead>
                    <tbody>
						@foreach($quizzes as $item)
                        <tr>
                            <td class="text-center">{!! $item->id  !!}</td>
                            <td>
							{{ $item->name }}
                                <small class="d-block">@if(!empty($item->content)) ({{ $item->content->title }}) @else (N/A) @endif</small>
                            </td>
                            <!--<td class="text-center">Jessica Polk</td>-->
                            <td class="text-center">
							{{ $item->questions->count() }}
                            </td>
							<?php
								$avg_grade = 0;
								$passed = 0;
								foreach($item->QuizResults as $result){
									$avg_grade += (int)$result->user_grade;
									if($result->status == 'pass'){
										$passed++;
									}
								}
							?>
                            <td class="text-center">
							{{ $item->QuizResults->count() }}
                                <span class="d-block">(Passed: {{$passed}})</span>
                            </td>
							@if($item->QuizResults->count()==0)
								<td class="text-center">0</td>
							@else
                            <td class="text-center">{{round($avg_grade/$item->QuizResults->count(),2)}}</td>
							@endif
						
							
                            <td class="text-center">@if($item->certificate==1) Yes @else No @endif</td>

                            <td class="text-center">
                                 <b class="c-g">{{ ucwords($item->status) }}</b></td>
                            <td class="text-center">
								
								<a href="{{url('/admin/quizzes/edit',$item->id)}}" title="Edit"><i class="fa fa-edit" aria-hidden="true"></i></a>
								<a href="{{url('/admin/quizzes/question/list',$item->id)}}" title="Questions"><i class="fas fa-question"></i></a>
								<a href="#" data-href="{{url('/admin/quizzes/delete',$item->id)}}" title="Delete" data-toggle="modal" data-target="#confirm-delete"><i class="fa fa-trash" aria-hidden="true"></i></a>								
                                <a href="{{ url('/') }}/admin/quizzes/{{$item->id}}/results" data-toggle="tooltip" title="Quizzes results">
                                    <i class="fa fa-poll-h fa-2x" aria-hidden="true"></i>
                                </a>

                            </td>
                        </tr>
						@endforeach
                    </tbody>
                </table>
            </div>
        </div>
                <div class="card-footer text-center">
            {!! $quizzes->appends($_GET)->links('pagination.default') !!}
        </div>
    </section>
	</div>
@endsection
