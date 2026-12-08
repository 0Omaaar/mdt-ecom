@extends('admin.base')

@section('title', 'Modifier le produit')
@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/selects/select2.min.css') }}">
    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/admin/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/icheck/icheck.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/icheck/custom.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/core/colors/palette-gradient.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/pages/invoice.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/plugins/animate/animate.css') }}">

<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

    @include('admin.products._styles')
@endsection

@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            @include('admin.workspace-heading', ['title' => 'Modifier le produit', 'parents' => ['Produits' => route('admin.products.index')]])

<div class="content-body">
                <section id="row-separator-form-layouts">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header">
                                    <h4 class="card-title"><i class="la la-product-hunt"></i> {{ $product->name }}</h4>
                                </div>
                                <div class="card-content collapse show">
                                    <div class="card-body">
                                        @include('admin.products._product_form', [
                                            'mode' => 'edit',
                                            'product' => $product,
                                            'image' => $image ?? $product->image,
                                            'images' => $images,
                                            'categories' => $categories,
                                            'subCategories' => $subCategories,
                                            'brands' => $brands,
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </div>
@endsection

@section('script')
    @include('admin.products._scripts_common')
    @include('admin.products._product_form_scripts')

    <script>
        // On the full edit page (not a modal), a successful save just shows the toast
        // and redirects back to the list, matching the create page's behaviour.
        document.addEventListener('product-form:success', function (e) {
            if (e.detail.mode === 'edit') {
                setTimeout(function () {
                    window.location.href = "{{ route('admin.products.index') }}";
                }, 600);
            }
        });
    </script>

    <script src="{{ asset('assets/admin/vendors/js/forms/select/select2.full.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/tables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/tables/datatable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/forms/icheck/icheck.min.js') }}"></script>

<script src="{{ asset('assets/admin/js/scripts/pages/invoices-list.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts/forms/select/form-select2.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts/modal/components-modal.js') }}"></script>
@endsection
