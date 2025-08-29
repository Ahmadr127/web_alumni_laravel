@extends('layouts/backend')
@section('title','Form Setting Menu')
@section('content-header')

<div class="container mx-auto px-4 py-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-primary px-6 py-4">
                <h3 class="text-white text-lg font-medium">SETTING MENU</h3>
            </div>

            <form action="{{ route('menu.store')}}" method="POST" class="p-6 space-y-6">
                @csrf

                @if(count($errors) > 0)
                <div class="bg-red-50 border-l-4 border-red-500 p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <i class="fas fa-exclamation-circle text-red-400"></i>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-red-700">
                                @foreach($errors->all() as $error)
                                    {{ $error }}<br>
                                @endforeach
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Form Fields -->
                <div class="space-y-4">
                    <!-- Title -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                        <input type="text" 
                               name="title" 
                               value="{{ old('title')}}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                               placeholder="Title Menu">
                    </div>

                    <!-- Link -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Link</label>
                        <input type="text" 
                               name="link" 
                               value="{{ old('link')}}" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                               placeholder="Link Misal">
                    </div>

                    <!-- Icon -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Icon</label>
                        <input type="text" 
                               name="icon" 
                               value="fa fa-check-circle" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary"
                               placeholder="Icon">
                    </div>

                    <!-- Sub Menu -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Sub Menu</label>
                        <select name="parent_id" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            <option selected disabled>Pilih</option>
                            @foreach($allMenus as $key => $value)
                                <option value="{{ $key }}">{{ $value}}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Jenis URL -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis URL</label>
                        <select name="jenis" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-primary focus:border-primary">
                            <option value="Internal">Internal</option>
                            <option value="Eksternal">Eksternal</option>
                        </select>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex space-x-4 pt-6 border-t border-gray-200">
                    <a href="{{ url('/menu') }}" 
                       class="inline-flex items-center px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg transition-colors">
                        <i class="fa fa-reply mr-2"></i> Batal
                    </a>
                    <button type="submit" 
                            class="inline-flex items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white rounded-lg transition-colors">
                        <i class="fa fa-send mr-2"></i> Simpan
                    </button>
                </div>
            </form>
        </div>

        <!-- Preview Card -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-primary px-6 py-4">
                <h3 class="text-white text-lg font-medium">PREVIEW</h3>
            </div>
            <div class="p-6">
                <ul class="space-y-2">
                    @foreach($menus as $menu)
                        <li class="flex items-center space-x-2">
                            <i class="{{ $menu->icon }}"></i>
                            <span>{{ $menu->title }}</span>
                            @if(count($menu->childs))
                                @include('menu.ul_menu',['childs' => $menu->childs])
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

@endsection
    @section('title','Form Setting Menu')
    @section('content-header')
    <section class="content-header">
    
    </section>
   
    <section class="content">
      <div class="container-fluid">
        <div class="row">

          <div class="col-md-6">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">SETTING MENU</h3>
              </div>
               <form class="form-horizontal" action="{{ route('menu.store')}}" method="POST">
                @csrf
                <div class="card-body">
                  @if(count($errors) > 0)
                      <div class="alert alert-danger  alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">×</button>
                        @foreach($errors->all() as $error)
                           {{ $error }}<br>
                            @endforeach
                      </div>
                  @endif
                  <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="{{ old('title')}}" class="form-control"  placeholder="Title Menu">
                  </div>

                  <div class="form-group">
                    <label>Link</label>
                    <input type="text" name="link" value="{{ old('link')}}" class="form-control"  placeholder="Link Misal">
                  </div>
                  
                  <div class="form-group">
                    <label>Icon</label>
                    <input type="text" name="icon" value="fa fa-check-circle" class="form-control"  placeholder="Icon">
                  </div>


                  <div class="form-group">
                          <label>Sub Menu</label>
                          <select class="form-control" name="parent_id">
                          <option selected disabled>Pilih</option>     
                         @foreach($allMenus as $key => $value)
                           <option value="{{ $key }}">{{ $value}}</option>
                         @endforeach
                      </select>
                   </div>

                 <div class="form-group">
                  <label>Jenis Url</label>
                   <select name="jenis" class="form-control select" tyle="width: 100%;">
                         <option value="Internal">Internal</option>
                         <option value="Eksternal">Eksternal</option>
                    </select>
                  </div>


                   
                </div>
                <div class="card-footer">
                 <a href="{{ url('/menu') }}" button  class="btn btn-primary fa fa-reply"> Batal </button></a>
              
                 <button type="submit" class="btn btn-success fa fa-send"> Simpan</button>
               </div>
             </form>
           </div>
         </div>


   

         <div class="col-md-6">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">PREVIEW</h3>
              </div>
                <div class="card-body">
                  
                  @foreach($menus as $menu)
                   <li> <a class="{{ $menu->icon }}"></a>
                     {{ $menu->title }}
                         @if(count($menu->childs))
                            @include('menu.ul_menu',['childs' => $menu->childs])
                         @endif
                   </li>
                  @endforeach

                  
                </div>
           </div>
         </div>


         </div>
       </div>
  
   </section>
   @endsection