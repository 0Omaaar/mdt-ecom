@extends('admin.base')

@section('title', 'Commandes')
@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/selects/select2.min.css') }}">

    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/admin/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/icheck/icheck.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/icheck/custom.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/core/colors/palette-gradient.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/pages/invoice.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/plugins/animate/animate.css') }}">

<style>
        th, td{
            text-align: center;
        }
    </style>
@endsection
@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            @include('admin.workspace-heading', ['title' => 'Commandes'])

            <div class="content-body">
                <section class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="invoices-list"
                                            class="table table-white-space table-bordered row-grouping display no-wrap icheck table-middle">
                                            <thead>
                                                <tr>
                                                    <th>N</th>
                                                    <th>IDC</th>
                                                    <th>Statut</th>
                                                    <th>Payment</th>
                                                    <th>Client</th>
                                                    <th>Type Liv</th>
                                                    <th>Nombre Prod</th>
                                                    <th>Date Commande</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($orders as $order)
                                                    <tr>
                                                        <td>{{ $loop->index + 1 }}</td>
                                                        <td>{{ $order->id }}</td>
                                                        <td style="text-transform: uppercase; font-weight: bolder;"
                                                            class="badge badge-{{ $order->status == 'validée' ? 'success' : ($order->status == 'en attente' ? '' : 'danger') }} mt-1"
                                                            >{{ $order->status }}</td>
                                                        <td style="text-transform: uppercase; font-weight: bolder;
                                                            color: {{ $order->payment_status == 'payé' ? '#28a745' :
                                                                    ($order->payment_status == 'non payé' ? '#dc3545' :
                                                                    ($order->payment_status == 'en attente' ? '#ffc107' : '#6c757d')) }}">
                                                            {{ $order->payment_status }}
                                                        </td>
                                                        <td>{{ $order->nom }}</td>
                                                        <td style="text-transform: uppercase;">{{ $order->shipping_method }}</td>
                                                        <td>{{ $order->items()->count() }}</td>
                                                        <td>{{ $order->created_at->diffForHumans() }}</td>
                                                         <td>
                                                            <span class="dropdown">
                                                                <button id="btnSearchDrop2" type="button"
                                                                    data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="true"
                                                                         class="btn btn-primary dropdown-toggle dropdown-menu-right"><i
                                                                        class="ft-settings"></i></button>
                                                                <span aria-labelledby="btnSearchDrop2" class="dropdown-menu mt-1 dropdown-menu-right">
                                                                    @if ($order->status != 'validée')
                                                                        <a class="dropdown-item" href="{{ route('admin.orders.validate', $order->id) }}">
                                                                            <i class="la la-check-circle text-success"></i> Valider La Commande
                                                                        </a>
                                                                    @endif
                                                                    @if ($order->status != 'annulée')
                                                                        <a href="{{ route('admin.orders.cancel', $order->id) }}" class="dropdown-item">
                                                                            <i class="la la-times-circle text-danger"></i> Annuler La Commande
                                                                        </a>
                                                                    @endif
                                                                    @if ($order->payment_status != 'payé')
                                                                        <a href="{{ route('admin.payments.validate', $order->id) }}" class="dropdown-item">
                                                                            <i class="la la-money text-success"></i> Valider Payment
                                                                        </a>
                                                                    @endif
                                                                    @if ($order->payment_status != 'non payé')
                                                                        <a href="{{ route('admin.payments.cancel', $order->id) }}" class="dropdown-item">
                                                                            <i class="la la-ban text-warning"></i> Annuler Payment
                                                                        </a>
                                                                    @endif
                                                                    @if ($order->payment_status != 'remboursé')
                                                                        <a href="{{ route('admin.payments.rembourser', $order->id) }}" class="dropdown-item">
                                                                            <i class="la la-undo text-info"></i> Rembourser Payment
                                                                        </a>
                                                                    @endif
                                                                    <a href="{{ route('admin.orders.show', ['id' => $order->id]) }}" class="dropdown-item">
                                                                        <i class="la la-eye text-primary"></i> Voir la Commande
                                                                    </a>
                                                                    <button data-toggle="modal" data-target="#delete{{ $order->id }}" class="dropdown-item">
                                                                        <i class="la la-trash text-danger"></i> Supprimer
                                                                    </button>
                                                                </span>

                                                            </span>
                                                        </td>

                                                    </tr>
                                                @endforeach

                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    @foreach ($orders as $order)
        @include('admin.orders.all-orders.delete')
    @endforeach
@endsection

@section('script')
    <!-- BEGIN Vendor JS-->

    <script src="{{ asset('assets/admin/vendors/js/forms/select/select2.full.min.js') }}"></script>

    <script src="{{ asset('assets/admin/vendors/js/tables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/tables/datatable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/forms/icheck/icheck.min.js') }}"></script>

<script src="{{ asset('assets/admin/js/scripts/pages/invoices-list.js') }}"></script>

    <script src="{{ asset('assets/admin/js/scripts/forms/select/form-select2.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts/modal/components-modal.js') }}"></script>

@endsection
