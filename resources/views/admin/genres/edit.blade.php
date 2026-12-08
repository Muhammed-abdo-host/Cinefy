<x-layout title="Edit movie — CineFy">
    <h1>Edit {{ $movie->title }}</h1>
    @include('admin.movies._form')
</x-layout>
