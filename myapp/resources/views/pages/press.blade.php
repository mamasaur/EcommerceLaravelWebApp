<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="font-script gold-accent text-5xl mb-2">Vehlle</h1>
            <h2 class="section-title mb-1">Press</h2>
            <p class="text-sm text-yellow-600 font-semibold">Media & News</p>
        </div>
    </x-slot>

    <div class="py-16">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Press Releases Section -->
            <div class="card-luxury rounded-2xl p-8 mb-8">
                <h2 class="section-title mb-4">Latest Press Releases</h2>
                <p class="text-gray-700 text-lg leading-relaxed mb-6">
                    Stay updated with the latest news and announcements from Vehlle.
                </p>
                
                <div class="space-y-6">
                    <div class="border-l-4 border-yellow-600 pl-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Vehlle Launches New Meal Kit Collection</h3>
                        <p class="text-sm text-gray-500 mb-2">Released: {{ now()->format('M d, Y') }}</p>
                        <p class="text-gray-600">Discover our latest curated meal kits designed for health-conscious food enthusiasts.</p>
                    </div>
                    
                    <div class="border-l-4 border-yellow-600 pl-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Expanding Our Local Partnership Network</h3>
                        <p class="text-sm text-gray-500 mb-2">Released: {{ now()->subMonth()->format('M d, Y') }}</p>
                        <p class="text-gray-600">We're proud to announce new partnerships with local farmers and artisans.</p>
                    </div>
                </div>
            </div>

            <!-- Media Kit Section -->
            <div class="card-luxury rounded-2xl p-8 mb-8">
                <h2 class="section-title mb-4">Media Kit</h2>
                <p class="text-gray-700 mb-4">
                    For journalists, bloggers, and media inquiries, please contact our press team at: <strong>press@vehlle.com</strong>
                </p>
                <p class="text-gray-600">
                    We provide high-resolution images, company facts, and brand guidelines upon request.
                </p>
            </div>

            <!-- Contact Press Section -->
            <div class="card-luxury rounded-2xl p-8">
                <h2 class="section-title mb-4">Contact Press</h2>
                <p class="text-gray-700 mb-4">
                    Have a media inquiry or want to feature Vehlle in your publication?
                </p>
                <p class="text-gray-600 mb-4">
                    Email: <a href="mailto:press@vehlle.com" class="text-yellow-600 hover:text-yellow-700 font-semibold">press@vehlle.com</a>
                </p>
                <a href="{{ route('contact') }}" class="inline-block mt-4 bg-yellow-600 text-white px-6 py-2 rounded-lg hover:bg-yellow-700 transition">
                    Send a Message
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
