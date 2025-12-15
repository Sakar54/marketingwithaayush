@extends('layouts.marketing')

@section('title', 'Marketing With Aayush - Digital Marketing Expert in Nepal | Social Media & Lead Generation')
@section('description', 'Top digital marketing expert in Nepal specializing in social media marketing, lead generation, and performance marketing. Get proven strategies that drive real business growth and ROI.')
@section('keywords', 'digital marketing expert Nepal, social media marketing Kathmandu, lead generation specialist, performance marketing Nepal, digital marketer Aayush, marketing consultant Nepal, social media strategy, content marketing Nepal')
@section('og_title', 'Marketing With Aayush - #1 Digital Marketing Expert in Nepal')
@section('og_description', 'Transform your business with proven digital marketing strategies. Expert in social media marketing, lead generation & performance marketing in Nepal. Get results that matter.')

@section('content')
    @include('components.hero')
    @include('components.about-section')
    @include('components.expectations')
    @include('components.case-studies')
    @include('components.trusted-brands')
    @include('components.cta-section')
@endsection