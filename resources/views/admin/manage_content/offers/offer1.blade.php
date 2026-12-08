@extends('admin.base')

@section('title', 'Offre vedette 1')
@section('head')

    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/admin/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/icheck/icheck.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/icheck/custom.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/spinner/jquery.bootstrap-touchspin.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/core/colors/palette-gradient.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/pages/ecommerce-cart.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/plugins/animate/animate.css') }}">

{{-- File Upload  --}}
     <link href="https://unpkg.com/filepond@^4/dist/filepond.css" rel="stylesheet" />
     <link
     href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.css"
     rel="stylesheet"
     />

    @php
        use Illuminate\Support\Str;
    @endphp
@endsection
@section('content')

<div class="app-content content">
    <div class="content-wrapper">
        @include('admin.workspace-heading', ['title' => 'Offre vedette 1', 'parents' => ['Page d’accueil' => route('admin.content.index')]])

        <div class="content-body">
             <div>
                <div class="card">
                    <div class="card-header">
                        Ancienne Offre 1 :
                    </div>
                    <div class="card-content">
                        <div class="card-body" style="text-align: center">
                            <img src="{{ asset('assets/user/images/offer/electronic/img_02.jpg') }}" width="40%" height="40%">
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header text-center text-white" style="background: rgb(218, 218, 218)">
                        <h4>Nouvelle Offre 1</h4>
                    </div>
                    <div class="card-content p-3">
                        <p class="text-muted text-center mb-3">La taille doit être : <strong>403 x 323</strong></p>
                        <form method="POST" enctype="multipart/form-data" action="#" class="text-center">
                            @csrf
                            <input type="file" id="offre1" name="offre1" required class="form-control-file mb-3" accept="image/*">
                        </form>
                    </div>
                </div>

                <div class="card" style="border-radius: 10px; border: 1px solid #e0e0e0; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                    <div class="card-header" style="background-color: #f5f5f5; padding: 15px; border-bottom: 1px solid #e0e0e0;">
                        <h5 style="margin: 0; color: #333;">Sélectionner un Produit</h5>
                    </div>
                    <div class="card-content" style="padding: 20px;">
                        <form action="{{ route('admin.content.offer1.path-product') }}" method="POST" id="product-form">
                            @csrf
                            <div class="card-body">
                                <label for="product-select" style="color: #555; font-weight: bold;">Choisissez un produit :</label>
                                <select id="product-select" class="form-control mb-3" name="product_id">
                                    <option disabled selected>-- Sélectionner un produit --</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}">{{ Str::limit($product->name, 50, '...') }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="card" style="border-radius: 10px; border: 1px solid #e0e0e0; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
                    <div class="card-header" style="background-color: #f5f5f5; padding: 15px; border-bottom: 1px solid #e0e0e0;">
                        <h5 style="margin: 0; color: #333;">Accès aux Détails</h5>
                    </div>
                    <div class="card-content" style="padding: 20px;">
                        <div class="card-body">
                            <p style="color: #555; line-height: 1.6;">
                                Pour accéder au titre et à la description, veuillez vous diriger avec ce chemin :
                                <code style="background-color: #f0f0f0; padding: 2px 4px; border-radius: 3px;">ressources/views/user/home.blade.php</code>
                                et se diriger vers les environ de ligne <strong>126</strong>.
                            </p>
                        </div>
                    </div>
                </div>
             </div>
        </div>
    </div>
</div>

@endsection

@section('script')

    <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
    <script src="https://unpkg.com/filepond@^4/dist/filepond.js"></script>

    <script>
        FilePond.registerPlugin(FilePondPluginImagePreview);

        // Offre1
        const offre1Input  = document.querySelector('#offre1');
        const offre1Pond = FilePond.create(offre1Input);
        offre1Pond.setOptions({
            server: {
                process: '{{ route('offre1.upload') }}',
                revert: '{{ route('offre1.delete') }}',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                },
            },
            maxFiles: 1,
        });

    </script>

<script>
        document.getElementById('product-select').addEventListener('change', function() {
            let form = document.getElementById('product-form');
            form.submit();
        });
    </script>

<script src="{{ asset('assets/admin/js/resizer.js') }}"></script>
    <script>
      imageMapResize();
    </script>

    <!-- BEGIN Vendor JS-->

<script src="{{ asset('assets/admin/vendors/js/forms/icheck/icheck.min.js') }}"></script>

<script src="{{ asset('assets/admin/js/scripts/pages/ecommerce-cart.js')}}"></script>

@endsection
