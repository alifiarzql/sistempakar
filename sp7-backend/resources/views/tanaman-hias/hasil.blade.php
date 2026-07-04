<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hasil Konsultasi Tanaman Hias</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .result-visual {
            position: relative;
            min-height: 260px;
            overflow: hidden;
            background:
                linear-gradient(135deg, rgba(251, 252, 248, .96), rgba(231, 239, 222, .92)),
                repeating-linear-gradient(0deg, rgba(47, 107, 63, .05) 0 1px, transparent 1px 34px);
        }

        .result-visual::before {
            content: "";
            position: absolute;
            left: 50%;
            bottom: 36px;
            width: 8px;
            height: 150px;
            border-radius: 999px;
            background: #315f3d;
            transform: translateX(-50%);
        }

        .leaf {
            position: absolute;
            width: 78px;
            height: 120px;
            border-radius: 78px 0 78px 0;
            background: linear-gradient(145deg, #2f6b3f, #9ebf64);
            transform-origin: bottom center;
        }

        .leaf.a { left: 35%; bottom: 96px; transform: rotate(-44deg); }
        .leaf.b { left: 51%; bottom: 98px; transform: rotate(42deg); background: linear-gradient(145deg, #24665a, #78a878); }
        .leaf.c { left: 29%; bottom: 46px; transform: rotate(-63deg) scale(.78); background: linear-gradient(145deg, #5b7f37, #c0c96d); }
        .leaf.d { left: 59%; bottom: 48px; transform: rotate(61deg) scale(.76); }
    </style>
</head>
<body class="bg-[#f4f6ef] text-[#172017] antialiased">
    <main class="mx-auto max-w-6xl px-5 py-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a class="inline-flex rounded-md border border-[#cbd9bd] bg-white px-4 py-2 text-sm font-semibold text-[#2f6b3f] shadow-sm hover:bg-[#fbfcf8]" href="{{ route('konsultasi.index') }}">
                Kembali ke Konsultasi
            </a>
            <span class="rounded-full border border-[#cbd9bd] bg-white px-3 py-1 text-xs font-semibold uppercase tracking-wide text-[#456c33]">
                Hasil #{{ $konsultasi->id }}
            </span>
        </div>

        <section class="mt-6 overflow-hidden rounded-lg border border-[#d9e3cf] bg-white shadow-sm">
            @if ($konsultasi->hasilTanaman)
                <div class="grid lg:grid-cols-[1fr_360px]">
                    <div class="p-6 lg:p-8">
                        <p class="text-sm font-semibold uppercase tracking-wide text-[#5b7f37]">Rekomendasi Terbaik</p>
                        <h1 class="mt-2 text-4xl font-bold leading-tight md:text-5xl">{{ $konsultasi->hasilTanaman->nama }}</h1>
                        <p class="mt-4 max-w-2xl text-base leading-8 text-[#536052]">{{ $konsultasi->hasilTanaman->deskripsi }}</p>

                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-lg border border-[#e3eadb] bg-[#fbfcf8] p-4">
                                <span class="text-sm text-[#536052]">Estimasi harga</span>
                                <strong class="mt-1 block text-2xl text-[#2f6b3f]">Rp{{ number_format($konsultasi->hasilTanaman->harga ?? 0, 0, ',', '.') }}</strong>
                            </div>
                            <div class="rounded-lg border border-[#e3eadb] bg-[#fbfcf8] p-4">
                                <span class="text-sm text-[#536052]">Rule yang cocok</span>
                                <strong class="mt-1 block text-2xl text-[#2f6b3f]">{{ $konsultasi->alasan['kode_rule'] ?? '-' }}</strong>
                            </div>
                        </div>

                        <div class="mt-6 rounded-lg border border-[#e3eadb] bg-[#fbfcf8] p-5">
                            <h2 class="text-lg font-bold">Cara Perawatan</h2>
                            <p class="mt-2 leading-7 text-[#536052]">{{ $konsultasi->hasilTanaman->cara_perawatan }}</p>
                        </div>
                    </div>

                    <div class="result-visual border-t border-[#d9e3cf] lg:border-l lg:border-t-0">
                        <div class="absolute left-5 top-5 rounded-lg bg-white/90 p-4 shadow-sm">
                            <span class="block text-xs font-semibold uppercase tracking-wide text-[#5b7f37]">Tanaman Cocok</span>
                            <span class="mt-1 block text-sm font-bold">{{ $konsultasi->hasilTanaman->nama }}</span>
                        </div>
                        <span class="leaf a"></span>
                        <span class="leaf b"></span>
                        <span class="leaf c"></span>
                        <span class="leaf d"></span>
                        <div class="absolute bottom-7 left-1/2 h-10 w-32 -translate-x-1/2 rounded-b-2xl rounded-t-md bg-[#b86b3f] shadow-[inset_0_-10px_18px_rgba(23,32,23,.12)]"></div>
                    </div>
                </div>
            @else
                <div class="p-6 lg:p-8">
                    <p class="text-sm font-semibold uppercase tracking-wide text-[#9b4a35]">Belum Ada Rule Cocok</p>
                    <h1 class="mt-2 text-4xl font-bold">Tanaman belum dapat direkomendasikan</h1>
                    <p class="mt-4 max-w-2xl leading-8 text-[#536052]">{{ $konsultasi->alasan['message'] ?? 'Rule belum tersedia untuk kombinasi jawaban ini.' }}</p>
                </div>
            @endif
        </section>

        <section class="mt-6 grid gap-6 lg:grid-cols-[360px_1fr]">
            <div class="rounded-lg border border-[#d9e3cf] bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold">Alasan Sistem</h2>
                <p class="mt-2 text-sm leading-6 text-[#536052]">{{ $konsultasi->alasan['description'] ?? ($konsultasi->alasan['message'] ?? '-') }}</p>
                <div class="mt-4 grid gap-2">
                    @foreach (($konsultasi->alasan['conditions'] ?? []) as $condition)
                        <div class="rounded-lg border border-[#e3eadb] bg-[#fbfcf8] p-3 text-sm">
                            <span class="block font-semibold">{{ $condition['pertanyaan'] }}</span>
                            <span class="mt-1 block text-[#536052]">{{ $condition['jawaban'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="rounded-lg border border-[#d9e3cf] bg-white p-5 shadow-sm">
                <h2 class="text-lg font-bold">Jawaban Konsultasi</h2>
                <div class="mt-4 grid gap-3 md:grid-cols-2">
                    @foreach ($konsultasi->details as $detail)
                        <div class="rounded-lg border border-[#e3eadb] bg-[#fbfcf8] p-4">
                            <span class="text-sm font-bold text-[#2f6b3f]">{{ $detail->pertanyaan->kode }}</span>
                            <p class="mt-1 font-semibold">{{ $detail->pertanyaan->teks }}</p>
                            <p class="mt-2 text-sm text-[#536052]">{{ $detail->pilihanJawaban->jawaban }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
</body>
</html>
