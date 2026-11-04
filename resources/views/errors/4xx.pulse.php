@extends('errors.layout')

@section('title')@t('errors.meta_client')@endsection

@section('content')
    <h1 class="errpage__title">@t('errors.client_title')</h1>
    <p class="errpage__text">@t('errors.client_text')</p>
@endsection

@section('actions')
    <a class="btn btn--primary" href="/">@t('errors.back_home') <span class="btn__arrow">&#8594;</span></a>
@endsection
