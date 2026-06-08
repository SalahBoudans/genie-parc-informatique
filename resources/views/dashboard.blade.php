@extends('layout.layout')
@section('content')
    <div class="page-header">
        <div class="row">
            <div class="col-sm-12">
                <h3 dir="auto" class="page-titlle">Bienvenue {{ Auth::user()->name }} @if (Auth::user()->role == 'admin') admin! @endif </h3>
                <ul class="breadcrumb">
                <li class="breadcrumb-item active">Page d'accueil</li>
                </ul>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body">
                    <div class="dash-widget-header">
                        <span class="dash-widget-icon text-primary border-primary">
                            <i class="fa-solid fa-school-flag"></i>
                        </span>
                        <div class="dash-count">
                            <h3>{{$Etablissement}}</h3>
                        </div>
                    </div>
                    <div class="dash-widget-info">
                        <h6 class="text-muted">Etablissements</h6>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-primary w-50"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body">
                    <div class="dash-widget-header">
                        <span class="dash-widget-icon text-success">
                            <i class="fa-solid fa-globe"></i>
                        </span>
                        <div class="dash-count">
                            <h3>{{$Internet}}</h3>
                        </div>
                    </div>
                    <div class="dash-widget-info">
                        
                        <h6 class="text-muted">Internet</h6>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-success w-50"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body">
                    <div class="dash-widget-header">
                        <span class="dash-widget-icon text-danger border-danger">
                            <i class="fa fa-suitcase"></i>
                        </span>
                        <div class="dash-count">
                            <h3>{{$VMM}}</h3>
                        </div>
                    </div>
                    <div class="dash-widget-info">
                        
                        <h6 class="text-muted">VMM</h6>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-danger w-50"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body">
                    <div class="dash-widget-header">
                        <span class="dash-widget-icon text-danger border-danger">
                            <i class="fa fa-sitemap"></i>
                        </span>
                        <div class="dash-count">
                            <h3>{{$SMM}}</h3>
                        </div>
                    </div>
                    <div class="dash-widget-info">
                        
                        <h6 class="text-muted">SMM</h6>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-danger w-50"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6 col-12">
            <div class="card">
                <div class="card-body">
                    <div class="dash-widget-header">
                        <span class="dash-widget-icon text-warning border-warning">
                            <i class="fa fa-users"></i>
                        </span>
                        <div class="dash-count">
                            <h3>{{$users}}</h3>
                        </div>
                    </div>
                    <div class="dash-widget-info">
                        
                        <h6 class="text-muted">Utilisateurs du système</h6>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-warning w-50"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 col-lg-6">
            <div class="card card-table p-3">
                <div class="card-header" style="padding-bottom: 0;padding-top:0;">
                    <h4 class="card-title ">Liste des Etablissements avec Compteurs VMM et SMM</h4>
                </div>
                <div class="card-body">
                    <form action="{{route('dashboard')}}" method="GET">
                        <label id="Search" style="margin-left: 62%;">
                            Recherche par nom ou Gresa :
                            <input type="search" name="search" class="form-control form-control-sm" placeholder="" aria-controls="product-table" >
                        </label>
                    </form>
                    <div class="table-responsive">
                        <table id="sales-table" class="datatable table table-hover table-center mb-0">
                            <thead>
                                <tr>
                                    <th>gresa</th>
                                    <th>Nom Etablissement</th>
                                    <th>Nomber de VMM</th>
                                    <th>Nomber de SMM</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($materiels as $materiel)
                                <tr>
                                    <td>{{$materiel->id}}</td>
                                    <td>{{$materiel->nom}}</td>
                                    <td>{{$materiel->vmm_count}}</td>
                                    <td>{{$materiel->smm_count}}</td>
                                </tr>
                                @endforeach
                                
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center mt-4">
                            {{$materiels->links()}}
                        </div>
                    </div>
                </div>
            </div>
        </div>


        {{-- ######################################### --}}
        <div class="col-md-12 col-lg-6" style="width: 40%">
            <!-- Pie Chart -->
            <div class="card card-chart">
                <div class="card-header">
                    <h4 class="card-title text-center">Répartition des ressources dans les établissements</h4>
                </div>
                <div class="card-body">
                    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                    <div class="canvas-container">
                        <canvas id="pieChart" >
                            <script>
                                // Get the canvas element
                                var ctx = document.getElementById('pieChart').getContext('2d');
                            
                                // Define the chart data
                                var data = {
                                size: {
                                    width: 450,
                                    height: 250
                                },
                                labels: ["Établissements possédant seulement l'Internet", 'Établissements possédant des materiels et Internet', 'Établissements sans matériels et Internet','Établissements possédant seulement des materiels'],
                                datasets: [{
                                    data: [{{$just_I}} , {{$all}} , {{$all_non}} , {{$just_M}}],
                                    backgroundColor: ["#FF6384", "#36A2EB", "#7bb13c","#FFCE56"]
                                }]
                                };
                            
                                // Create the chart
                                var myChart = new Chart(ctx, {
                                type: 'pie',
                                data: data
                                });
                            </script>
                        </canvas>
                    </div>
                </div>
            </div>
                    <!-- /Pie Chart -->
        </div>
    </div>
        
        
    
@endsection