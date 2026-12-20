
@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-3">Benvingut/da a PixelStock</h1>

    <p class="text-muted">
        Has iniciat sessió correctament.
    </p>

    <div class="row g-3">

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Empleats</h5>
                    <p class="card-text">Consulta els empleats de PixelStock.</p>
                    <a href="{{ route('empleats.index') }}" class="btn btn-primary">
                        Veure empleats
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Productes</h5>
                    <p class="card-text">Consulta el catàleg de productes.</p>
                    <a href="{{ route('productes.index') }}" class="btn btn-primary">
                        Veure productes
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Categories</h5>
                    <p class="card-text">Consulta les categories dels productes.</p>
                    <a href="{{ route('categories.index') }}" class="btn btn-primary">
                        Veure categories
                    </a>
                </div>
            </div>
        </div>

    </div>
@endsection
