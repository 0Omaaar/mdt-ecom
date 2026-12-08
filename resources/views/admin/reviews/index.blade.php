@extends('admin.base')

@section('title', 'Avis produits')
@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/selects/select2.min.css') }}">

    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/admin/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/icheck/icheck.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/icheck/custom.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/core/colors/palette-gradient.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/pages/invoice.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/plugins/animate/animate.css') }}">

@endsection
@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            @include('admin.workspace-heading', ['title' => 'Avis produits'])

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
                                                    <th>Produit</th>
                                                    <th>Nom</th>
                                                    <th>Email</th>
                                                    <th>Sujet</th>
                                                    <th>Statut</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($reviews as $review)
                                                    <tr>
                                                        <td>{{ $loop->index + 1 }}</td>
                                                        <td style="cursor: pointer" onclick="window.location.href='{{ route('admin.products.show', $review->product->id) }}'">
                                                            @if($review->product->image != null)
                                                            <img src="{{ asset('images/products/' . $review->product->id . '/' . $review->product->image) }}"
                                                            style="border-radius: 4%"
                                                            alt="{{ $review->product->name }}" width="50" height="50">
                                                            @else
                                                                <span style="color: rgb(234, 109, 109)">Aucune image</span>
                                                            @endif
                                                        </td>
                                                        <td>{{ $review->name }}</td>
                                                        <td>{{ $review->email }}</td>
                                                        <td>{{ $review->subject }}</td>
                                                        <td><span class="badge badge-lg badge-{{ $review->status == 'Non Traité' ? 'danger' : 'success' }}">{{ $review->status }}</span></td>
                                                        <td>
                                                            <span class="dropdown">
                                                                <button id="btnSearchDrop2" type="button"
                                                                    data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="true"
                                                                    class="btn btn-primary dropdown-toggle dropdown-menu-right"><i
                                                                        class="ft-settings"></i></button>
                                                                <span aria-labelledby="btnSearchDrop2"
                                                                    class="dropdown-menu mt-1 dropdown-menu-right">
                                                                    <button data-toggle="modal" data-target="#viewMessage{{ $review->id }}" class="dropdown-item"><i
                                                                        class="la la-eye"></i> Voir Message</button>
                                                                    <a href="{{ route('admin.products.show', $review->product->id) }}" class="dropdown-item"><i
                                                                                class="la la-tag"></i> Voir Produit</a>
                                                                    <button data-toggle="modal" data-target="#deleteReview{{ $review->id }}" class="dropdown-item"><i
                                                                            class="la la-trash"></i> Supprimer</button>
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

    @foreach ($reviews as $review)
        @include('admin.reviews.delete')
        @include('admin.reviews.show-message')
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
