@extends('layout.layout')
@section('content')
    <div class="container-fluid">
        @if(session('success'))
            <div class="container alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif
                                    <!-- Page Header -->

        <div class="page-header">
            <h3 class="page-title text-success">utilisateurs</h3>
        </div>
        <div class="card">
            <div class="card-body custom-edit-service">
                <div style="text-align: end">
                    <form action="{{route('users.index')}}" method="GET">
                        <label >
                            Recherche par nom :
                            <input type="search" name="search" class="form-control form-control-sm" placeholder="" aria-controls="product-table" value="{{old('search')}}">
                        </label>
                    </form>
                </div>
                {{-- <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('users.create')}}">Ajouter un utilisateur <i class="fa-solid fa-school"></i></a>
                    </div>
                    <div class="col-md-6">
                        <form action="{{route('users.index')}}" method="GET">
                            <label id="Search" style="margin-left: 63%;">
                                Recherche par nom :
                                <input type="search" name="search" class="form-control form-control-sm" placeholder="" aria-controls="product-table" >
                            </label>
                        </form>
                    </div>
                </div> --}}

                                    <!-- End Page Header -->

                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th scope="col">Nom</th>
                            <th scope="col">Email</th>
                            <th scope="col">Role</th>
                            <th scope="col">date de création</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($users->isNotEmpty())
                        @foreach ($users as $user)
                        <tr>
                            <td>{{$user->name}}</td>
                            <td>{{($user->email)}}</td>
                            <td>{{$user->role}}</td>
                            <td>{{$user->created_at}}</td>                            
                            <td>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal" onclick="UserEditModal('{{ $user->id }}', '{{ $user->name }}', '{{ $user->email }}','{{ $user->role }}')">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#DeleteModal" onclick="DeleteModal('{{ $user->id }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                        @else
                            <tr>
                                <td colspan="4">Aucun utilisateur trouvé</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                    @if ($users)
                                <!-- Edit-Modal -->
                    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Modifier Un utilisateur</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                
                                <form action="{{route('users.update')}}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div style="display: none">
                                        <label for="id" class="form-label">entre id de user :</label>
                                        <input type="text" name="id" id="id" class="form-control" >
                                    </div>
                                    <label for="email" class="form-label">entre l'email :</label>
                                    <input type="text" name="email" id="email" class="form-control">
                                    <label for="name" class="form-label">entre le nom :</label>
                                    <input type="text" name="name" id="name" class="form-control" >
                                    <label for="role" class="form-label">entre le role :</label>
                                    <input type="text" name="role" id="role" class="form-control" >
                            </div>
                            <div class="modal-footer">
                                <input type="submit" class="btn btn-primary" value="Sauvegarder les modifications">
                                </form>
                            </div>
                        </div>
                        </div>
                    </div>
                                <!--END Edite-Modal -->

                                <!-- Delete-Modal -->
                    <div class="modal fade" id="DeleteModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="Delete-modal">
                                <i class="fa fa-triangle-exclamation"></i>
                            </div>
                            <h2 class="h2-model">Vous etes sure?</h2>
                            <p class="p-model">vous ne pourrez pas revenir en arrière</p>
                            <form action="{{route('users.destroy')}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <div class="button_t">
                                <input type="text" name="id" id="idDel" style="display: none">
                                <button class="btn btn-success" type="submit"><i class="fa-solid fa-trash-can"></i> Suprimer!</button> 
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Annuler!</button>
                                </div>
                            </form>
                        </div>
                        </div>
                    </div>
                                <!-- END Delete-Modal -->
                    @endif 
            </div>
        </div>
    </div>
@endsection



