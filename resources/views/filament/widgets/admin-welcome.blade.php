<x-filament-widgets::widget>
    <section class="border border-[#191613] bg-[#191613] px-6 py-7 text-[#fbf9f5] sm:px-10 sm:py-9">
        <div class="max-w-3xl">
            <p class="text-[0.68rem] font-semibold uppercase tracking-[0.2em] text-[#d8b9a9]">CALMATS / Admin control room</p>
            <h2 class="mt-4 font-serif text-3xl font-normal tracking-[-0.025em] sm:text-4xl" style="font-family: 'Newsreader', Georgia, serif;">
                Selamat datang, {{ filament()->getUserName(filament()->auth()->user()) }}.
            </h2>
            <p class="mt-3 max-w-xl text-sm leading-6 text-[#f4f0ea]/80">
                Kelola produk, stok varian, foto warna, publikasi katalog, dan moderasi Community dari satu tempat.
            </p>

            <div class="mt-7 flex flex-wrap gap-3">
                <a
                    href="{{ \App\Filament\Resources\Products\ProductResource::getUrl('create') }}"
                    class="inline-flex min-h-11 items-center gap-2 rounded-[2px] bg-[#7b171c] px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-[#f4f0ea] transition-colors hover:bg-[#fbf9f5] hover:text-[#191613]"
                >
                    <span aria-hidden="true">+</span> Tambah produk
                </a>
                <a
                    href="{{ \App\Filament\Resources\Products\ProductResource::getUrl('index') }}"
                    class="inline-flex min-h-11 items-center rounded-[2px] border border-[#f4f0ea]/30 px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-[#fbf9f5] transition-colors hover:border-[#fbf9f5] hover:bg-[#fbf9f5] hover:text-[#191613]"
                >
                    Kelola katalog
                </a>
                <a
                    href="{{ \App\Filament\Resources\CommunityPosts\CommunityPostResource::getUrl('index') }}"
                    class="inline-flex min-h-11 items-center rounded-[2px] border border-[#f4f0ea]/30 px-5 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-[#fbf9f5] transition-colors hover:border-[#fbf9f5] hover:bg-[#fbf9f5] hover:text-[#191613]"
                >
                    Moderasi Community
                </a>
                <a
                    href="{{ route('home') }}"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex min-h-11 items-center px-3 py-2.5 text-xs font-semibold uppercase tracking-[0.16em] text-[#f4f0ea]/85 underline-offset-4 transition-colors hover:text-[#fbf9f5] hover:underline"
                >
                    Lihat website
                </a>
            </div>
        </div>
    </section>
</x-filament-widgets::widget>
