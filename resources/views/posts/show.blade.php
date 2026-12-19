@extends('layouts.app')

@section('title', $post->title . ' - Casa Smart Shop')
@section('meta_description', $post->meta_description ?? Str::limit(strip_tags($post->excerpt), 150))

@section('og_type', 'article')

@push('schema')
    @php
        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->meta_description ?? Str::limit(strip_tags($post->excerpt), 150),
            'datePublished' => ($post->published_at ?? $post->created_at)->toIso8601String(),
            'dateModified' => $post->updated_at->toIso8601String(),
            'author' => [
                '@type' => 'Organization',
                'name' => 'Casa Smart Shop',
                'url' => config('app.url'),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Casa Smart Shop',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/icon_final.png'),
                ],
            ],
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => url()->current(),
            ],
        ];

        if ($post->image) {
            $jsonLd['image'] = [asset('storage/' . $post->image)];
        }
    @endphp

    <script type="application/ld+json">
        {!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

@section('content')
    <div class="max-w-7xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <main class="lg:col-span-2 bg-white p-2 md:p-8 rounded-2xl border border-gray-100 shadow-sm">

                <div class="flex items-center gap-2 text-xs font-semibold text-amber-600 uppercase mb-3">
                    <span>{{ $post->category->name ?? 'Geral' }}</span>
                    <span>•</span>
                    <span class="text-slate-400">{{ $post->published_at?->format('d/m/Y') }}</span>
                </div>

                @if ($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                        class="w-full h-72 md:h-96 object-contain rounded-xl mb-5">
                @endif

                <h1 class="text-2xl md:text-4xl font-extrabold text-slate-800 leading-tight mb-3">
                    {{ $post->title }}
                </h1>

                <div class="mb-10 space-y-6">
                    @if (is_array($post->content))
                        @foreach ($post->content as $block)
                            @if (($block['type'] ?? null) === 'text')
                                <div
                                    class="post-content prose max-w-none leading-relaxed
                                    prose-h2:mt-3 prose-h2:mb-1 prose-h2:text-slate-700
                                    prose-h3:my-1 prose-h3:text-slate-700
                                    prose-p:my-0
                                    prose-ul:list-disc prose-ul:my-0
                                    marker:text-amber-500 marker:font-bold
                                    prose-a:text-amber-600 hover:prose-a:text-amber-700 prose-a:font-semibold prose-a:underline
                                    prose-img:w-full md:prose-img:w-1/2 md:prose-img:mx-auto
                                    prose-figcaption:hidden
                                    prose-figure:my-0
                                    prose-hr:my-4
                                    prose-th:px-1 prose-th:py-1 prose-th:text-left prose-th:text-xs prose-th:font-semibold prose-th:text-gray-700 prose-th:whitespace-nowrap
                                    prose-td:px-1 prose-td:py-1 prose-td:text-left prose-td:text-xs prose-td:text-gray-700 prose-td:whitespace-nowrap">
                                    {!! $block['data']['tiptapcontent'] ?? $block['data']['content'] ?? '' !!}
                                </div>
                            @elseif(($block['type'] ?? null) === 'affiliate_product')
                                <x-affiliate-card
                                    :title="$block['data']['title']"
                                    :description="$block['data']['description'] ?? null"
                                    :image="$block['data']['image']"
                                    :link="$block['data']['link']"
                                    :price="$block['data']['price'] ?? null"
                                    :store="$block['data']['store'] ?? 'amazon'" />
                            @endif
                        @endforeach

                        <p class="text-[11px] text-gray-500 italic">
                            Transparência: Este artigo contém links de afiliados. Se você comprar por eles,
                            podemos receber uma comissão sem custo adicional para você.
                        </p>
                    @else
                        <div
                            class="post-content prose max-w-none text-slate-700 leading-6
                            prose-ul:list-disc prose-ul:pl-6
                            prose-p:my-1
                            prose-h2:mt-3 prose-h2:mb-1
                            prose-h3:mt-3 prose-h3:mb-1
                            prose-a:text-amber-600 hover:prose-a:text-amber-700 prose-a:font-semibold prose-a:underline
                            marker:text-amber-500 marker:font-bold">
                            {!! $post->content !!}
                        </div>
                    @endif
                </div>

                <!-- Bloco de Produtos Afiliados (Amazon CTA) -->
                @if ($post->products && $post->products->isNotEmpty())
                    <div class="mt-12 pt-8 border-t border-gray-100">
                        <h3 class="text-xl font-bold text-slate-900 mb-6 flex items-center gap-2">
                            🛒 Produto(s) Recomendado(s) neste Artigo
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($post->products as $product)
                                <div
                                    class="bg-amber-50/50 border border-amber-200/60 rounded-xl p-5 flex flex-col justify-between">
                                    <div>
                                        @if ($product->is_featured)
                                            <span
                                                class="bg-amber-500 text-white text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full mb-2 inline-block">
                                                Melhor Escolha
                                            </span>
                                        @endif

                                        <div class="flex items-center gap-4 mb-4">
                                            @if ($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}"
                                                    alt="{{ $product->name }}"
                                                    class="w-20 h-20 object-contain rounded-lg bg-white p-2 border border-gray-100">
                                            @endif
                                            <div>
                                                <h4 class="font-bold text-slate-900 text-lg">{{ $product->name }}</h4>
                                                @if ($product->brand)
                                                    <p class="text-xs text-gray-500 mt-0.5">Marca: {{ $product->brand }}</p>
                                                @endif
                                                @if ($product->price)
                                                    <p class="text-lg font-extrabold text-slate-900 mt-1">
                                                        R$ {{ number_format($product->price, 2, ',', '.') }}
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <a href="{{ $product->affiliate_link }}" target="_blank"
                                        rel="sponsored nofollow noopener"
                                        class="bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-sm px-4 py-2 rounded-lg transition shadow-sm text-center">
                                        Ver na Amazon →
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </main>

            <aside class="lg:col-span-1">
                <x-sidebar-posts :category="$post->category" :except-post-id="$post->id" />
            </aside>
        </div>
    </div>

    <!-- Lightbox de Imagens -->
    <div id="image-lightbox"
        class="fixed inset-0 z-50 hidden items-center justify-center bg-black/85 p-4 cursor-zoom-out"
        role="dialog"
        aria-modal="true"
        aria-label="Visualização ampliada da imagem">
        <button id="lightbox-close"
            type="button"
            aria-label="Fechar imagem"
            class="absolute top-4 right-4 text-white/80 hover:text-white text-3xl leading-none font-bold px-3 py-1">
            ×
        </button>
        <img id="lightbox-img"
            src=""
            alt=""
            class="max-h-[90vh] max-w-[90vw] rounded-lg object-contain shadow-2xl cursor-default">
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const lightbox = document.getElementById('image-lightbox');
            const lightboxImg = document.getElementById('lightbox-img');
            const closeBtn = document.getElementById('lightbox-close');

            const openLightbox = (src, alt) => {
                lightboxImg.src = src;
                lightboxImg.alt = alt || '';
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
                document.body.style.overflow = 'hidden';
            };

            const closeLightbox = () => {
                lightbox.classList.add('hidden');
                lightbox.classList.remove('flex');
                lightboxImg.src = '';
                document.body.style.overflow = '';
            };

            document.querySelectorAll('.post-content img').forEach((img) => {
                img.classList.add('cursor-zoom-in', 'transition', 'hover:opacity-90');
                img.addEventListener('click', () => {
                    openLightbox(img.currentSrc || img.src, img.alt);
                });
            });

            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox || e.target === closeBtn) {
                    closeLightbox();
                }
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
                    closeLightbox();
                }
            });
        });
    </script>
@endsection