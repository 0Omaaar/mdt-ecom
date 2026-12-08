@extends('admin.base')

@section('title', 'Ajouter un produit')

@section('head')
    @include('admin.products._styles')
@endsection

@section('content')
    @include('admin.workspace-heading', [
        'title' => 'Ajouter un produit',
        'parents' => ['Produits' => route('admin.products.index')],
    ])
    @include('admin.products._product_form', ['mode' => 'create'])
@endsection

@section('script')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script src="{{ asset('assets/admin/js/mdt-product-form.js') }}"></script>
@endsection
