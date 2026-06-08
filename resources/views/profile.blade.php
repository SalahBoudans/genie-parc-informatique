@extends('layout.layout')
@section('content')
<div class="content container-fluid">

    <!-- Page Header -->
    <div class="page-header">
        <div class="row">
            <div class="col">
<h3 class="page-title">Profile</h3>
<ul class="breadcrumb">
<li class="breadcrumb-item"><a href="http://127.0.0.1:8000/dashboard">Dashboard</a></li>
<li class="breadcrumb-item active">Profile</li>
</ul>
</div>
        </div>
    </div>
    <!-- /Page Header -->
    
    <div class="row">
<div class="col-md-12">
<div class="profile-header">
<div class="row align-items-center">
    <div class="col-auto profile-image">
        <a href="#">
            <img class="rounded-circle" alt="User Image" src="http://127.0.0.1:8000/assets/img/avatar.png">
        </a>
    </div>
    <div class="col ml-md-n2 profile-user-info">
        <h4 class="user-name mb-0">karim amghari</h4>
        <h6 class="text-muted">karim@gmail.com</h6>
    </div>

</div>
</div>
<div class="profile-menu">
<ul class="nav nav-tabs nav-tabs-solid">
    <li class="nav-item">
        <a class="nav-link active" data-toggle="tab" href="#per_details_tab">About</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#password_tab">Password</a>
    </li>
</ul>
</div>
<div class="tab-content profile-tab-cont">

<!-- Personal Details Tab -->
<div class="tab-pane fade show active" id="per_details_tab">

    <!-- Personal Details -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title d-flex justify-content-between">
                        <span>Personal Details</span>
                        <a class="edit-link" data-toggle="modal" href="#edit_personal_details"><i class="fa fa-edit mr-1"></i>Edit</a>
                    </h5>
                    <div class="row">
                        <p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Name</p>
                        <p class="col-sm-10">karim amghari</p>
                    </div>

                    <div class="row">
                        <p class="col-sm-2 text-muted text-sm-right mb-0 mb-sm-3">Email ID</p>
                        <p class="col-sm-10">karim@gmail.com</p>
                    </div>

                    <div class="row">
                        <p class="col-sm-2 text-muted text-sm-right mv-0 mb-sm-3">User Role</p>
                        <p class="col-sm-10">
                                                                    sales-person
                                                                </p>
                    </div>

                </div>
            </div>

            <!-- Edit Details Modal -->
            <div class="modal fade" id="edit_personal_details" role="dialog" aria-hidden="true" style="display: none;">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Personal Details</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">×</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" enctype="multipart/form-data" action="http://127.0.0.1:8000/profile/9">
                                <input type="hidden" name="_token" value="tzSCNAV3JZtvNpxoCVDHZEZ7tRFJ1RSVIvgYcY72">											<div class="row form-row">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label>Full Name</label>
                                            <input class="form-control" name="name" type="text" value="karim amghari" placeholder="Full Name">
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label>email</label>
                                            <input class="form-control" name="email" type="text" value="karim@gmail.com" placeholder="Email">
                                        </div>
                                    </div>
                                                                                    <div class="col-12">
                                        <div class="form-group">
                                            <label>User Avatar</label>
                                            <input type="file" value="" class="form-control" name="avatar">
                                        </div>
                                    </div>

                                </div>
                                <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Edit Details Modal -->

        </div>


    </div>
    <!-- /Personal Details -->

</div>
<!-- /Personal Details Tab -->

<!-- Change Password Tab -->
<div id="password_tab" class="tab-pane fade">

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Change Password</h5>
            <div class="row">
                <div class="col-md-10 col-lg-12">
                    <form method="POST" action="http://127.0.0.1:8000/profile/update-password/9">
                        <input type="hidden" name="_token" value="tzSCNAV3JZtvNpxoCVDHZEZ7tRFJ1RSVIvgYcY72">									<input type="hidden" name="_method" value="PUT">									<div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" class="form-control" placeholder="enter your current password">
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="password" class="form-control" placeholder="enter your new password">
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="repeat your new password">
                        </div>
                        <button class="btn btn-primary" type="submit">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- /Change Password Tab -->

</div>
</div>
</div>
    <!-- add sales modal-->
    <!-- Add Sale Modal -->
<div class="modal fade" id="add_sales" aria-hidden="true" role="dialog">
<div class="modal-dialog modal-dialog-centered" role="document">
<div class="modal-content">
<div class="modal-header">
    <h5 class="modal-title">Sell Product</h5>
    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true">×</span>
    </button>
</div>
<div class="modal-body">
    <form method="POST" action="http://127.0.0.1:8000/sales">
        <input type="hidden" name="_token" value="tzSCNAV3JZtvNpxoCVDHZEZ7tRFJ1RSVIvgYcY72">                    <div class="row form-row">
            <div class="col-12">
                <div class="form-group">
                    <label>Product <span class="text-danger">*</span></label>
                    <select class="select2 form-select form-control select2-hidden-accessible" name="product" data-select2-id="select2-data-1-ceb1" tabindex="-1" aria-hidden="true"> 
                                                                                                                                                            <option value="21" data-select2-id="select2-data-3-7leb">dsfs</option>
                                                                                                                                            </select><span class="select2 select2-container select2-container--default" dir="ltr" data-select2-id="select2-data-2-c65j" style="width: auto;"><span class="selection"><span class="select2-selection select2-selection--single" role="combobox" aria-haspopup="true" aria-expanded="false" tabindex="0" aria-disabled="false" aria-labelledby="select2-product-6g-container" aria-controls="select2-product-6g-container"><span class="select2-selection__rendered" id="select2-product-6g-container" role="textbox" aria-readonly="true" title="dsfs">dsfs</span><span class="select2-selection__arrow" role="presentation"><b role="presentation"></b></span></span></span><span class="dropdown-wrapper" aria-hidden="true"></span></span>
                </div>
            </div>
            <div class="col-12">
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="number" value="1" class="form-control" name="quantity">
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Save Changes</button>
    </form>
</div>
</div>
</div>
</div>
<!-- /ADD Sale Modal -->                 <!-- / add sales modal -->
</div>
@endsection