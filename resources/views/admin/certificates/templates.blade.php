@extends('admin.newlayout.layout',['breadcom'=>['Certificates','Certificate Templates']])
@section('title')
    {{ trans('Admin Panel -     Certificate Templates') }}
@endsection
@section('page')
                <div class="section-body">
                    
    <section class="card">
	@if ($message = Session::get('msg'))  
			<div class="alert alert-success alert-block">  
				<button type="button" class="close" data-dismiss="alert">?</button>   
					<strong>{{ $message }}</strong>  
			</div>  
			@endif 
        <div class="card-body">
            <table class="table table-bordered table-striped mb-none" id="datatable-basic">
                <thead>
                <tr>
                    <th>Title</th>
                    <th class="text-center" width="100">Controls</th>
                </tr>
                </thead>
                <tbody>
					@foreach($templates as $item)
                    <tr>
                        <th>{{$item->title}}</th>
                        <th class="text-center" width="100">
                            <a href="{{url('/')}}/admin/certificates/templates/{{$item->id}}/edit" title="Edit"><i class="fa fa-edit" aria-hidden="true"></i></a>
                            <a href="#"  data-href="{{url('/')}}/admin/certificates/templates/{{$item->id}}/delete" title="Delete" data-toggle="modal" data-target="#confirm-delete"><i class="fa fa-times" aria-hidden="true"></i></a>
							 <a target="_blank" href="{{url('/')}}/admin/certificates/templates/{{$item->id}}/preview" title="Preview Certificate"><i class="fa fa-eye" aria-hidden="true"></i></a>
                        </th>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

                </div>
  @endsection  