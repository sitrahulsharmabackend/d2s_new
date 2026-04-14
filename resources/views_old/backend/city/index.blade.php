<x-app-layout title="{{$title}}" :headerelements="$headerelements">

    <section class="panel">
        <div class="tabs-custom">
            <ul class="nav nav-tabs">
                <li class="active">
                    <a href="#list" data-toggle="tab"><i class="fas fa-list-ul"></i> {{ strpos($title, "Edit") !== false ? str_replace('Edit','',$title) : str_replace('Create','',$title) }} List</a>
                </li>
                <li class="">
                    <a href="#create" data-toggle="tab"><i class="far fa-edit"></i> {{ strpos($title, "Edit") !== false ? $title : 'Create ' . $title }}</a>
                </li>
            </ul>
            <div class="tab-content">
                <div id="list" class="tab-pane active">
                    <div class="mb-md table-responsive">
                        <table class="table table-bordered table-hover table-condensed mb-none table-city" data-ajax-url = "{{route('city.index')}}"> <!---table-export--->
                            <thead>
                                <tr>
                                    <th width="50">Sl</th>
                                    <th>Name</th>
                                    <th>State Name</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th class="no-sort">Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane " id="create">
                        <form></form>
                        <form action="{{ isset($id) ? route('city.update', $city->id) : route('city.store') }}#create" class="form-horizontal form-bordered validate" enctype="multipart/form-data" method="post" accept-charset="utf-8">
                          @csrf
                          @if(isset($id))
                          @method('PUT')
                          @endif

                        <div class="form-group">
                            <label class="col-md-3 control-label">State Name <span class="required">*</span></label>
                            <div class="col-md-6">
                                <select class="form-control" name="state_id">
                                    <option value="" selected disabled>Select State</option>
                                    @foreach($State as $OB)
                                    <option value="{{$OB->id}}" {{old('state_id',isset($city) ? $city->state_id == $OB->id ? 'selected' : '' : '')}}>{{$OB->name}}</option>
                                    @endforeach
                                </select>
                                <span class="error">@error('state_id') {{  $message  }} @enderror</span>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-md-3 control-label">Name <span class="required">*</span></label>
                            <div class="col-md-6">
                                <input type="text" class="form-control" autofocus name="name" value="{{old('name',isset($city) ? $city->name : '')}}" />
                                <span class="error">@error('name') {{  $message  }} @enderror</span>
                            </div>
                        </div>
                        
                        <footer class="panel-footer mt-lg">
                            <div class="row">
                                <div class="col-md-2 col-md-offset-3">
                                    <button type="submit" class="btn btn-success" name="submit" value="save">
                                        <i class="fas fa-plus-circle"></i> Save                             </button>
                                    </div>
                                </div>  
                            </footer>
                        </form>         </div>
                    </div>
                </div>
            </section>

        </x-app-layout>    
