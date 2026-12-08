@extends('admin.base')

@section('head')
    @include('admin.manage_content.media-styles')
@endsection

@section('content')
    @include('admin.workspace-heading', ['title' => $pageTitle, 'parents' => ['Page d’accueil' => route('admin.content.index')]])

    <div class="admin-dashboard-grid">
        @include('admin.manage_content.media-card', [
            'uploadField' => $uploadField,
            'imagePath' => 'assets/user/images/offer/electronic/' . $imageFile,
            'imageLabel' => 'Visuel de l’offre',
            'imageSize' => '403 × 323',
        ])
        <section class="card">
            <header class="card-header"><h2 class="card-title">Produit associé</h2></header>
            <div class="card-body">
                <form action="{{ route($productRoute) }}" method="POST" id="product-form">
                    @csrf
                    <label for="product-select">Sélectionner un produit</label>
                    <select id="product-select" class="form-control" name="product_id">
                        <option disabled selected>Choisir dans le catalogue</option>
                        @foreach ($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </section>
    </div>
@endsection

@section('script')
    @include('admin.manage_content.media-scripts')
    <script>
        document.getElementById('product-select').addEventListener('change', function () {
            this.form.submit();
        });
    </script>
@endsection
