@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h2>

    @if(auth()->user()->hasRole('super_admin'))
        @include('dashboard.super-admin')
    @elseif(auth()->user()->hasRole('manager'))
        @include('dashboard.manager')
    @elseif(auth()->user()->hasRole('kepala_report_analyst'))
        @include('dashboard.kepala-ra')
    @elseif(auth()->user()->hasRole('kepala_cabang'))
        @include('dashboard.kepala-cabang')
    @elseif(auth()->user()->hasRole('staff_oc'))
        @include('dashboard.staff-oc')
    @elseif(auth()->user()->hasRole('cabang'))
        @include('dashboard.cabang')
    @else
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle"></i> Dashboard belum tersedia untuk role Anda.
        </div>
    @endif
</div>
@endsection
