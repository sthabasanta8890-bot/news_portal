<x-frontend-layout>
    <section class="container mx-auto px-10 mt-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <img src="https://picsum.photos/1200/400" alt="News" class="w-full h-90 object-cover">

            <div class="p-6 shadow-2xl">
                <span class="bg-green-500 text-white font-bold px-3 py-1 rounded text-sm">
                    Breaking News
                </span>

                <h2 class="text-3xl font-bold mt-4">
                    Major Event Happening Around The World
                </h2>

                <p class="text-gray-600 mt-3">
                    Stay updated with the latest developments and breaking stories from around the globe.
                </p>
            </div>
        </div>
    </section>

    <!-- Latest News -->
    <section class="container mx-auto px-4 mt-10 mb-10 shadow-2xl">
        <h2 class="text-2xl font-bold mb-6 px-3 ml-4">Latest News</h2>

        <div class="grid md:grid-cols-3 gap-6">
            @foreach ( $technology_news as $news)
            <div class="bg-white rounded-lg shadow">
                <img class="w-full rounded-t-lg" src="{{ asset(Storage::url($news->image)) }}" alt="{{ $news->image }}">
                <div class="p-4">
                    <h3 class="font-bold text-lg">
                        {{ $news->title }}
                    </h3>
                    <p class="text-gray-600 mt-2">
                        {{$news->meta_key}}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </section>
</x-frontend-layout>
