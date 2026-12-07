@extends('errors::minimal')

@section('title', 'Accès refusé')
@section('code', '403')
@section('message', $exception->getMessage() ?: 'Vous n’avez pas accès à cette page.')
