@extends('admin.base')

@section('title', 'Marques')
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
            @include('admin.workspace-heading', ['title' => 'Marques'])

            <div class="content-body">
                <section class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-head">
                                <div class="card-header">
                                    <h4 class="card-title">Marques</h4>
                                    <a class="heading-elements-toggle"><i class="la la-ellipsis-h font-medium-3"></i></a>
                                    <div class="heading-elements">
                                        <button data-toggle="modal" data-target="#flipInY" class="btn btn-primary btn-sm"><i
                                                class="ft-plus white"></i> Ajouter Une
                                            Marque</button>

                                        @include('admin.brands.add')
                                        
                                </div>
                            </div>
                            <div class="card-content">
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="invoices-list"
                                            class="table table-white-space table-bordered row-grouping display no-wrap icheck table-middle">
                                            <thead>
                                                <tr>
                                                    <th>N</th>
                                                    <th>Image</th>
                                                    <th>Nom</th>
                                                    <th>Nombre Produits</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($brands as $brand)
                                                    <tr>
                                                        <td>{{ $loop->index + 1 }}</td>
                                                        <td>
                                                            @if($brand->image != null)
                                                                <img src="{{ \App\Support\CatalogImages::library('brands', $brand->image) }}"
                                                                style="border-radius: 4%"
                                                                alt="{{ $brand->name }}" width="50" height="50">
                                                            @else
                                                                <span style="color: rgb(234, 109, 109)">Aucune image</span>
                                                            @endif</td>
                                                        <td>{{ $brand->name }}</td>
                                                        <td>
                                                            <span
                                                                class="badge badge-success badge-lg">{{ $brand->products()->count() }}</span>
                                                        </td>
                                                        <td>
                                                            <span class="dropdown">
                                                                <button id="brand-menu-{{ $brand->id }}" type="button" aria-label="Actions" data-boundary="viewport"
                                                                    data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="false"
                                                                   class="btn btn-primary dropdown-toggle dropdown-menu-right"><i
                                                                        class="ft-settings"></i></button>
                                                                <span aria-labelledby="brand-menu-{{ $brand->id }}"
                                                                    class="dropdown-menu mt-1 dropdown-menu-right">
                                                                    <button data-toggle="modal" data-target="#editBrand{{ $brand->id }}" class="dropdown-item"><i
                                                                        class="la la-pencil"></i> Modifier</button>
                                                                    <a href="#" class="dropdown-item"><i
                                                                                class="la la-eye"></i> Voir Produits</a>
                                                                    <button data-toggle="modal" data-target="#deleteBrand{{ $brand->id }}" class="dropdown-item"><i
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

    @foreach ($brands as $brand)
        @include('admin.brands.delete')
        @include('admin.brands.edit')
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

    <script>
        function previewImageAdd(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('image-preview-brand');
                output.src = reader.result;
                output.style.display = 'block';
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        function removePreviewAdd(){
            var output = document.getElementById('image-preview-brand');
            output.src = '';
            output.style.display = 'none';
        }

        function previewImage(event, brandId) {
            var reader = new FileReader();
            reader.onload = function() {
                var output = document.getElementById('image-preview-brand-' + brandId);
                output.src = '';
                output.src = reader.result;
                output.style.display = 'block';
            }
            reader.readAsDataURL(event.target.files[0]);
        }

        function removePreview(brandId) {
            var output = document.getElementById('image-preview-brand-' + brandId);
            output.src = '';
            // output.style.display = 'none';
        }

    </script>
@endsection
