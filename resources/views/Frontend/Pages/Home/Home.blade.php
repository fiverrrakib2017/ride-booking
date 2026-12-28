@extends('Frontend.Layout.App')

@section('content')
    <!-- ================= Hero (Carousel) ================= -->
    @include('Frontend.Component.Hero')

    <!-- ================= Notice Ticker ================= -->
    @include('Frontend.Component.Notice')

    <!-- ================= Features ================= -->
    @include('Frontend.Component.Features')

    <!-- ================= History ================= -->
    @include('Frontend.Component.History')


    <!-- ================= About + Stats ================= -->
    @include('Frontend.Component.About')
    <!-- ================= Principal Message ================= -->
    @include('Frontend.Component.Principal_message')

    <!-- ================= Teachers ================= -->

    @include('Frontend.Component.Teacher')
    <!-- ================= Videos ================= -->
    @include('Frontend.Component.Videos')

    <!-- ================= News / Announcements ================= -->
    @include('Frontend.Component.News')

    <!-- ================= Results ================= -->
    @include('Frontend.Component.Results')

    <!-- ================= Gallery ================= -->
    @include('Frontend.Component.Gallery')

    <!-- ================= CTA ================= -->
    @include('Frontend.Component.Addmission')

    <!-- ================= Contact ================= -->
    @include('Frontend.Component.Contact')
@endsection

