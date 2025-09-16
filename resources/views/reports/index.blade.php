@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center py-3 mb-4 border-bottom">
        <h1 class="h2">Reports</h1>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Assets Report</h5>
                    <p class="card-text">View detailed report of all assets with their status and details.</p>
                    <a href="{{ route('reports.assets') }}" class="btn btn-primary">View Assets Report</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Assignments Report</h5>
                    <p class="card-text">View report of all asset assignments and their history.</p>
                    <a href="{{ route('reports.assignments') }}" class="btn btn-primary">View Assignments Report</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">Maintenance Report</h5>
                    <p class="card-text">View report of all maintenance activities and their status.</p>
                    <a href="{{ route('reports.maintenances') }}" class="btn btn-primary">View Maintenance Report</a>
                </div>
            </div>
        </div>
    </div>
@endsection