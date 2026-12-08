<x-layout :title="'Edit ' . $genre->name . ' — CineFy'">
    <section class="page-heading">
        <p class="eyebrow">Organize the library</p>
        <h1>Edit {{ $genre->name }}</h1>
        <p class="admin-page-description">Keep this category clear and easy to recognize.</p>
    </section>
    @include('admin.genres._form')
</x-layout>
