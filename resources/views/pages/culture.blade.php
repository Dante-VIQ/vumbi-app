@extends('layouts.app')

@section('title', $culture->name . ' Culture & Traditions | Vumbi Ventures')
@section('description', Str::limit(trim(strip_tags($culture->detail)), 155))

@section('content')
<livewire:culture-show  :culture="$culture"/>
@endsection