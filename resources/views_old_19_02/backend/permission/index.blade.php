<x-app-layout title="{{ $title }}" :headerelements="$headerelements">

    <section class="panel">
        <div class="tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#list" data-toggle="tab"><i class="fas fa-list-ul"></i>
                        {{ strpos($title, 'Edit') !== false ? str_replace('Edit', '', $title) : str_replace('Create', '', $title) }}
                        List</a>
                </li>
                <li class="">
                    <a href="#create" data-toggle="tab"><i class="far fa-edit"></i>
                        {{ strpos($title, 'Edit') !== false ? $title : 'Create ' . $title }}</a>
                </li>
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-permission"
                            data-ajax-url = "{{ route('permission.index') }}"> <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>Name</th>
                                    <th>Date</th>
                                    {{-- <th>Status</th> --}}
                                    <th class="no-sort">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
                <div class="tab-pane " id="create">
                    <form></form>
                    <form
                        action="{{ isset($id) ? route('permission.update', $permission->id) : route('permission.store') }}#create"
                        class="form-horizontal form-bordered validate" enctype="multipart/form-data" method="post"
                        accept-charset="utf-8">
                        @csrf
                        @if (isset($id))
                            @method('PUT')
                        @endif
                        <div class="form-group">
                            <label class="col-md-3 control-label">Name <span class="required">*</span></label>
                            <div class="col-md-6">
                                <input type="text" class="form-control input-n" autofocus name="name"
                                    value="{{ old('name', isset($permission) ? $permission->name : '') }}" />
                                <span class="error">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </div>
                        </div>

                        <footer class="panel-footer mt-lg">
                            <div class="row">
                                <div class="col-md-2 col-md-offset-3">
                                    <button type="submit" class="btn btn-default btn-block" name="submit"
                                        value="save">
                                        <i class="fas fa-plus-circle"></i> Save </button>
                                </div>
                            </div>
                        </footer>
                    </form>
                </div>
            </div>
        </div>



        <div class="modal fade" id="permissionModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel">
            <div class="modal-dialog" role="document">
              <div class="modal-content">
                <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                  <h4 class="modal-title" id="exampleModalLabel">Edit {{ $title }}</h4>
                </div>
                <div class="modal-body">
                  <form action="" class="validate" enctype="multipart/form-data" method="post">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                      <label for="modal-name" class="control-label">Name:</label>
                      <input type="text" class="form-control input-n" name="name" id="modal-name" required="">
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
                </div>
              </div>
            </div>
          </div>
    </section>

</x-app-layout>
