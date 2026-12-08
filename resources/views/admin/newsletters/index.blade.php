@extends('admin.base')

@section('title', 'Abonnés à la newsletter')
@section('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/selects/select2.min.css') }}">

    <link rel="stylesheet" type="text/css"
        href="{{ asset('assets/admin/vendors/css/tables/datatable/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/icheck/icheck.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/vendors/css/forms/icheck/custom.css') }}">

<link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/core/colors/palette-gradient.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/pages/invoice.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/admin/css/plugins/animate/animate.css') }}">

<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
@endsection
@section('content')
    <div class="app-content content">
        <div class="content-wrapper">
            @include('admin.workspace-heading', ['title' => 'Abonnés à la newsletter'])

            <div class="content-body">
                <section class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-content">
                                <div class="card-body">
                                    <button id="sendMailButton" class="btn btn-success" data-toggle="modal"
                                        data-target="#sendEmail"
                                        style="margin-left: 41%; color: white; cursor: pointer;">Envoyer Mail</button>

<div class="table-responsive">
                                        <table id="invoices-list"
                                            class="table table-white-space table-bordered row-grouping display no-wrap icheck table-middle">
                                            <thead>
                                                <tr>
                                                    <th><input type="checkbox" onclick="checkAll(this)"></th>
                                                    <th>N</th>
                                                    <th>Email</th>
                                                    <th>Envoyé le</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($newsletters as $newsletter)
                                                    <tr>
                                                        <td><input type="checkbox" class="select_item" name="mail[]"
                                                                value="{{ $newsletter->email }}"></td>
                                                        <td>{{ $loop->index + 1 }}</td>
                                                        <td>{{ $newsletter->email }}</td>
                                                        <td>{{ $newsletter->created_at->diffForHumans() }}</td>
                                                        <td>
                                                            <span class="dropdown">
                                                                <button id="btnSearchDrop2" type="button"
                                                                    data-toggle="dropdown" aria-haspopup="true"
                                                                    aria-expanded="true"
                                                                    class="btn btn-primary dropdown-toggle dropdown-menu-right"><i
                                                                        class="ft-settings"></i></button>
                                                                <span aria-labelledby="btnSearchDrop2"
                                                                    class="dropdown-menu mt-1 dropdown-menu-right">
                                                                    <button data-toggle="modal"
                                                                        data-target="#viewMessage{{ $newsletter->id }}"
                                                                        class="dropdown-item"><i class="la la-eye"></i> Voir
                                                                        Message</button>
                                                                    <button data-toggle="modal"
                                                                        data-target="#deleteNewsLetter{{ $newsletter->id }}"
                                                                        class="dropdown-item"><i class="la la-trash"></i>
                                                                        Supprimer</button>
                                                                </span>
                                                            </span>
                                                        </td>
                                                    </tr>

@endforeach
                                            </tbody>
                                            @include('admin.newsletters.sendMail')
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

    @foreach ($newsletters as $newsletter)
        @include('admin.newsletters.delete')
    @endforeach
@endsection

@section('script')
    <script>
        document.getElementById("sendMailButton").addEventListener("click", function() {
            var selectedEmails = [];
            document.querySelectorAll('.select_item:checked').forEach(function(checkbox) {
                selectedEmails.push(checkbox.value);
            });

            document.getElementById("emailsList").value = selectedEmails.join(", ");

            window.selectedEmails = selectedEmails;
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#productSelect').select2({
                templateResult: function(state) {
                    if (!state.id) {
                        return state.text;
                    }
                    var $state = $('<span><img src="' + $(state.element).data('image') +
                        '" class="img-flag" style="width: 50px; height: auto; margin-right: 10px;" />' +
                        state.text + '</span>');
                    return $state;
                },
                templateSelection: function(state) {
                    return state.text;
                }
            });
        });
    </script>

    <script>
        function checkAll(bx) {
            var cbs = document.getElementsByTagName('input');
            for (var i = 0; i < cbs.length; i++) {
                if (cbs[i].type == 'checkbox') {
                    cbs[i].checked = bx.checked;
                }
            }
        }
    </script>

<!-- BEGIN Vendor JS-->

    <script src="{{ asset('assets/admin/vendors/js/forms/select/select2.full.min.js') }}"></script>

    <script src="{{ asset('assets/admin/vendors/js/tables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/tables/datatable/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('assets/admin/vendors/js/forms/icheck/icheck.min.js') }}"></script>

<script src="{{ asset('assets/admin/js/scripts/pages/invoices-list.js') }}"></script>

    <script src="{{ asset('assets/admin/js/scripts/forms/select/form-select2.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts/modal/components-modal.js') }}"></script>
@endsection
