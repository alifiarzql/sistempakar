<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Pakar Pemilihan Tanaman Hias</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .leaf-art {
            position: relative;
            min-height: 280px;
            overflow: hidden;
            border: 1px solid #d9e3cf;
            background:
                linear-gradient(135deg, rgba(251, 252, 248, .92), rgba(231, 239, 222, .9)),
                repeating-linear-gradient(90deg, rgba(47, 107, 63, .06) 0 1px, transparent 1px 36px);
        }

        .leaf-art::before {
            content: "";
            position: absolute;
            left: 50%;
            bottom: 34px;
            width: 8px;
            height: 170px;
            border-radius: 999px;
            background: #315f3d;
            transform: translateX(-50%) rotate(-3deg);
        }

        .leaf {
            position: absolute;
            width: 86px;
            height: 132px;
            border-radius: 86px 0 86px 0;
            background: linear-gradient(145deg, #2f6b3f, #8fb05a);
            box-shadow: inset -12px -18px 28px rgba(23, 32, 23, .14);
            transform-origin: bottom center;
        }

        .leaf.one { left: 38%; bottom: 108px; transform: rotate(-42deg); }
        .leaf.two { left: 51%; bottom: 112px; transform: rotate(38deg) scale(.95); }
        .leaf.three { left: 31%; bottom: 52px; transform: rotate(-62deg) scale(.78); background: linear-gradient(145deg, #5b7f37, #c0c96d); }
        .leaf.four { left: 57%; bottom: 56px; transform: rotate(58deg) scale(.76); background: linear-gradient(145deg, #24665a, #78a878); }

        .answer-card:has(input:checked) {
            border-color: #2f6b3f;
            background: #f1f7ec;
            box-shadow: 0 12px 30px rgba(47, 107, 63, .12);
        }
    </style>
</head>
<body class="bg-[#f4f6ef] text-[#172017] antialiased">
    <main class="min-h-screen">
        <section class="border-b border-[#d9e3cf] bg-[#fbfcf8]">
            <div class="mx-auto grid max-w-7xl gap-8 px-5 py-8 lg:grid-cols-[1.08fr_0.92fr] lg:items-center lg:py-12">
                <div>
                    <div class="inline-flex items-center gap-2 rounded-full border border-[#cbd9bd] bg-white px-3 py-1 text-xs font-semibold uppercase tracking-wide text-[#456c33]">
                        <span class="h-2 w-2 rounded-full bg-[#6d9f43]"></span>
                        Prototype Sistem Pakar
                    </div>
                    <h1 class="mt-4 max-w-3xl text-4xl font-bold leading-tight text-[#172017] md:text-6xl">
                        Pemilihan Tanaman Hias Berbasis Forward Chaining
                    </h1>
                    <p class="mt-5 max-w-2xl text-base leading-8 text-[#536052]">
                        Sistem membaca jawaban pengguna, mencocokkannya dengan rule di database, lalu menampilkan rekomendasi tanaman hias beserta alasan dan cara perawatannya.
                    </p>

                    <div class="mt-7 grid max-w-2xl gap-3 sm:grid-cols-3">
                        <div class="rounded-lg border border-[#d9e3cf] bg-white p-4 shadow-sm">
                            <span class="text-sm text-[#536052]">Tanaman</span>
                            <strong class="mt-1 block text-3xl">{{ $tanamans->count() }}</strong>
                        </div>
                        <div class="rounded-lg border border-[#d9e3cf] bg-white p-4 shadow-sm">
                            <span class="text-sm text-[#536052]">Pertanyaan</span>
                            <strong class="mt-1 block text-3xl">{{ $pertanyaans->count() }}</strong>
                        </div>
                        <div class="rounded-lg border border-[#d9e3cf] bg-white p-4 shadow-sm">
                            <span class="text-sm text-[#536052]">Riwayat</span>
                            <strong class="mt-1 block text-3xl">{{ $riwayat->count() }}</strong>
                        </div>
                    </div>
                </div>

                <div class="leaf-art rounded-lg shadow-sm">
                    <div class="absolute left-5 top-5 rounded-lg bg-white/90 p-4 shadow-sm">
                        <span class="block text-xs font-semibold uppercase tracking-wide text-[#5b7f37]">Knowledge Base</span>
                        <span class="mt-1 block text-sm text-[#536052]">Tanaman, pertanyaan, jawaban, dan rule tersimpan di database.</span>
                    </div>
                    <span class="leaf one"></span>
                    <span class="leaf two"></span>
                    <span class="leaf three"></span>
                    <span class="leaf four"></span>
                    <div class="absolute bottom-6 left-1/2 h-11 w-36 -translate-x-1/2 rounded-b-2xl rounded-t-md bg-[#b86b3f] shadow-[inset_0_-10px_18px_rgba(23,32,23,.12)]"></div>
                </div>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl gap-6 px-5 py-8 lg:grid-cols-[1fr_380px]">
            <form method="POST" action="{{ route('konsultasi.store') }}" class="rounded-lg border border-[#d9e3cf] bg-white p-5 shadow-sm lg:p-6">
                @csrf
                <div class="mb-6 flex flex-wrap items-end justify-between gap-4 border-b border-[#e3eadb] pb-5">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide text-[#5b7f37]">Konsultasi</p>
                        <h2 class="mt-1 text-2xl font-bold">Temukan Tanaman yang Paling Cocok</h2>
                    </div>
                    <button class="rounded-md bg-[#2f6b3f] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#245532] focus:outline-none focus:ring-4 focus:ring-[#b8cf9b]" type="submit">
                        Lihat Rekomendasi
                    </button>
                </div>

                @if ($errors->any())
                    <div class="mb-5 rounded-md border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="grid gap-5">
                    @foreach ($pertanyaans as $pertanyaan)
                        <fieldset class="rounded-lg border border-[#e3eadb] bg-[#fbfcf8] p-4">
                            <legend class="rounded-full bg-white px-3 py-1 text-sm font-bold text-[#2f6b3f] shadow-sm">{{ $pertanyaan->kode }}</legend>
                            <p class="mb-4 mt-1 text-lg font-semibold">{{ $pertanyaan->teks }}</p>
                            <div class="grid gap-3 sm:grid-cols-2">
                                @foreach ($pertanyaan->pilihanJawabans as $pilihan)
                                    <label class="answer-card flex min-h-16 cursor-pointer items-center gap-3 rounded-lg border border-[#d9e3cf] bg-white p-4 text-sm transition hover:-translate-y-0.5 hover:border-[#8cae67]">
                                        <input class="h-4 w-4 shrink-0 accent-[#2f6b3f]" type="radio" name="jawaban[{{ $pertanyaan->id }}]" value="{{ $pilihan->id }}" required>
                                        <span class="font-medium">{{ $pilihan->jawaban }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                    @endforeach
                </div>
            </form>

            <aside class="grid content-start gap-6">
                <div class="rounded-lg border border-[#d9e3cf] bg-white p-5 shadow-sm">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-lg font-bold">Tanaman di Database</h2>
                        <span class="rounded-full bg-[#eef5e7] px-3 py-1 text-xs font-semibold text-[#456c33]">{{ $tanamans->count() }} data</span>
                    </div>
                    <div class="mt-4 grid gap-3">
                        @foreach ($tanamans as $tanaman)
                            <article class="rounded-lg border border-[#e3eadb] bg-[#fbfcf8] p-4">
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="font-bold">{{ $tanaman->nama }}</h3>
                                    <span class="whitespace-nowrap rounded-full bg-white px-3 py-1 text-xs font-semibold text-[#2f6b3f]">Rp{{ number_format($tanaman->harga ?? 0, 0, ',', '.') }}</span>
                                </div>
                                <p class="mt-2 text-sm leading-6 text-[#536052]">{{ $tanaman->deskripsi }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-lg border border-[#d9e3cf] bg-white p-5 shadow-sm">
                    <h2 class="text-lg font-bold">Riwayat Terbaru</h2>
                    <div class="mt-4 grid gap-3">
                        @forelse ($riwayat as $item)
                            <a class="rounded-lg border border-[#e3eadb] bg-[#fbfcf8] p-4 text-sm transition hover:border-[#8cae67] hover:bg-white" href="{{ route('konsultasi.hasil', $item) }}">
                                <span class="block font-bold">{{ $item->hasilTanaman?->nama ?? 'Tidak ada rule cocok' }}</span>
                                <span class="mt-1 block text-[#536052]">{{ $item->created_at->format('d M Y H:i') }}</span>
                            </a>
                        @empty
                            <p class="rounded-lg border border-dashed border-[#cbd9bd] p-4 text-sm text-[#536052]">Belum ada konsultasi.</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </section>
    </main>
</body>
</html>
