@extends('admin.base')

@section('title', 'Modifier le produit')

@section('head')
    @include('admin.products._styles')
@endsection

@section('content')
    @include('admin.workspace-heading', [
        'title' => 'Modifier le produit',
        'parents' => ['Produits' => route('admin.products.index'), $product->name => route('admin.products.show', $product->id)],
    ])
    @include('admin.products._product_form', ['mode' => 'edit'])
@endsection

@section('script')
    <script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>
    <script src="{{ asset('assets/admin/js/mdt-product-form.js') }}"></script>
@endsection
