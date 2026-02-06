@extends('admin.newlayout.layout',['breadcom'=>['Certificates','Certificates Template']])
@section('title')
    {{ trans('Admin Panel -     Templates') }}
@endsection
@section('page')
 <div class="section-body">
    <section class="card card-collapsed">
        <div class="card-body">
            <p>Student : [student] </p>
            <hr>
            <p>Course : [course] </p>
            <hr>
            <p>Mark : [mark] </p>
        </div>
    </section>

    <section class="card">
        <div class="card-body">

            <form action="{{url('/')}}/admin/certificates/templates/store" id="templateForm" class="form-horizontal form-bordered" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" @if(isset($template)) value="{{$template->id}}" @endif>
                <div class="form-group">
                    <label class="col-md-4 control-label" for="inputDefault">Title</label>
                    <div class="col-md-11">
                        <input type="text" name="title" class="form-control " @if(isset($template)) value="{{$template->title}}" @endif>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>
				<div class="form-group">
                    <label class="col-md-4 control-label" for="inputDefault">Image (Only Png Image is accepted)</label>
                    <div class="col-md-11">
                        <input type="file" name="image" class="form-control" id="image">
                        <div class="invalid-feedback"></div>
                    </div>
					<input type="hidden" name="image_backup" class="form-control" id="image_backup" @if(isset($template->image)) value="{{$template->image}}" @endif>
					@if(isset($template->image))
					<div class="col-md-11">
						<img src="{{url('/public/assets/certificate',$template->image)}}" style="height:100px;width:100px;">
					</div>
					@endif
                </div>
                <!--<div class="input-group " style="display: flex;margin-bottom: 24px;padding: 0 15px">
                    <button id="lfm_image" data-input="image" data-preview="holder" class="btn btn-primary">
                        Choose
                    </button>
                    <input id="image" class="form-control " type="text" dir="ltr" name="image" @if(isset($template)) value="{{$template->image}}" @endif>
                    <div class="input-group-prepend view-selected cu-p" data-toggle="modal" data-target="#ImageModal" data-whatever="image">
                        <span class="input-group-text">
                            <i class="fa fa-eye" aria-hidden="true"></i>
                        </span>
                    </div>
                </div>-->
                <div class="invalid-feedback"></div>
                <div class="h-20"></div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="inputDefault">Position x</label>
                            <div class="col-md-11">
                                <input type="text" name="position_x" class="form-control " @if(isset($template)) value="{{$template->position_x}}" @endif>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="inputDefault">Position y</label>
                            <div class="col-md-11">
                                <input type="text" name="position_y" class="form-control " @if(isset($template)) value="{{$template->position_y}}" @endif>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="inputDefault">Font size</label>
                            <div class="col-md-11">
                                <input type="text" name="font_size" class="form-control " @if(isset($template)) value="{{$template->font_size}}" @endif>
                                <div class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label class="col-md-4 control-label" for="inputDefault">Text color</label>
                            <div class="col-md-11">
                                <input type="text" name="text_color" class="form-control " @if(isset($template)) value="{{$template->text_color}}" @endif>
                                <div class="invalid-feedback"></div>
                                <div>like : (#e1e1e1) or (#ffffff) or (#000000)</div>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="form-group ">
                    <label class="col-md-4 control-label" for="inputDefault">Message body</label>
                    <div class="col-md-12">
                        <textarea class="form-control text-left  " dir="ltr" rows="6" name="body" style="height: auto!important; ">@if(isset($template)) {{$template->body}} @endif</textarea>
                        <div class="invalid-feedback"></div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="custom-switches-stacked">
                        <label class="custom-switch">
                            <input type="hidden" name="status" value="draft">
                            <input type="checkbox" name="status" value="publish" @if(isset($template)) {{$template->status == "publish" ? 'checked':''}} @endif class="custom-switch-input"/>
                            <span class="custom-switch-indicator"></span>
                            <label class="custom-switch-description" for="inputDefault">Status</label>
                        </label>
                    </div>
                    <div class="h-15"></div>
                </div>

                <div class="form-group">
                    <div class="col-md-12">
                        <button class="btn btn-primary pull-left" id="submiter" type="submit">Save Changes</button>
                        <!--<button class="btn btn-danger pull-left" id="preview" type="button">Preview certificate</button>-->
                    </div>
                </div>

            </form>
        </div>
    </section>
</div>

@endsection  
