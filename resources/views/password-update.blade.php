<form action="/admin/profile/security/update" class="form-horizontal form-bordered" method="post">
    {{ csrf_field() }}
    <div class="form-group">
        <label class="col-md-3 control-label" for="inputReadOnly">{{ trans('admin.email') }}</label>
        <div class="col-md-6">
            <input type="text" value="{{ $user->email }}" id="inputReadOnly" class="form-control text-left" dir="ltr" disabled>
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-3 control-label" for="inputDefault">{{ trans('admin.new_password') }}</label>
        <div class="col-md-6">
            <input type="password" name="password" class="form-control" id="inputDefault" required>
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-3 control-label" for="inputDefault">{{ trans('admin.new_password_repeat') }}</label>
        <div class="col-md-6">
            <input type="password" name="re_password" class="form-control" id="inputDefault" required>
        </div>
    </div>

    <div class="form-group">
        <label class="col-md-3 control-label"></label>
        <div class="col-md-6">
            <button class="btn btn-primary" type="submit">{{ trans('admin.save_changes') }}</button>
        </div>
    </div>

</form>