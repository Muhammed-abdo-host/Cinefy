<x-layout title="Edit movie — CineFy">
    <section class="page-heading">
        <p class="eyebrow">Collection details</p>
        <h1>Edit {{ $movie->title }}</h1>
        <p class="admin-page-description">Update the details shown to movie lovers.</p>
    </section>
    @include('admin.movies._form')
</x-layout>
