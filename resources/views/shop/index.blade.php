<x-guest-layout>
     
    <div class="container mx-auto px-4 py-8 mt-16">
        <h1 class="text-4xl font-bold text-center mb-8 text-gray-800 relative inline-block after:content-[''] after:block after:w-16 after:h-1 after:bg-indigo-600 after:mx-auto after:mt-2">
            Our Shop
        </h1>

       <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
    @forelse ($products as $product)

        <x-product-card :product="$product" />

    @empty
        <p class="col-span-full text-center text-gray-500">No products found.</p>
    @endforelse
</div>  

        <div class="mt-8">
            {{ $products->links() }}
        </div>
    </div>

    
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const cards = document.querySelectorAll(".bg-white");
            const showCards = () => {
                const trigger = window.innerHeight * 0.9;
                cards.forEach(card => {
                    const top = card.getBoundingClientRect().top;
                    if(top < trigger){
                        card.classList.add("opacity-100", "translate-y-0");
                    }
                });
            };
            window.addEventListener("scroll", showCards);
            window.addEventListener("load", showCards);
        });
    </script>
</x-guest-layout>
