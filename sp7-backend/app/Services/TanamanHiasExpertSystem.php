<?php

namespace App\Services;

use App\Models\Konsultasi;
use App\Models\KonsultasiDetail;
use App\Models\PilihanJawaban;
use App\Models\Rule;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TanamanHiasExpertSystem
{
    public function resolvePilihanJawabans(array $jawaban): Collection
    {
        $ids = collect($jawaban)->filter(fn ($value) => is_numeric($value))->map(fn ($value) => (int) $value);
        $codes = collect($jawaban)->reject(fn ($value) => is_numeric($value))->map(fn ($value) => (string) $value);

        $pilihanJawabans = PilihanJawaban::query()
            ->with('pertanyaan')
            ->where(function ($query) use ($ids, $codes) {
                $query->whereIn('id', $ids)
                    ->orWhereIn('kode', $codes);
            })
            ->get();

        if ($pilihanJawabans->count() !== count($jawaban)) {
            throw ValidationException::withMessages([
                'jawaban' => 'Beberapa pilihan jawaban tidak ditemukan.',
            ]);
        }

        if ($pilihanJawabans->pluck('pertanyaan_id')->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages([
                'jawaban' => 'Setiap pertanyaan hanya boleh memiliki satu jawaban.',
            ]);
        }

        return $pilihanJawabans;
    }

    public function findBestRule(Collection $pilihanJawabans): ?Rule
    {
        $selectedIds = $pilihanJawabans->pluck('id')->all();

        return Rule::query()
            ->with(['tanaman', 'conditions.pilihanJawaban.pertanyaan'])
            ->get()
            ->filter(function (Rule $rule) use ($selectedIds) {
                $conditionIds = $rule->conditions->pluck('pilihan_jawaban_id')->all();

                return count($conditionIds) > 0
                    && empty(array_diff($conditionIds, $selectedIds));
            })
            ->sort(function (Rule $left, Rule $right) {
                $specificity = $right->conditions->count() <=> $left->conditions->count();

                return $specificity !== 0
                    ? $specificity
                    : strcmp($left->kode_rule, $right->kode_rule);
            })
            ->first();
    }

    public function createKonsultasi(array $jawaban, ?int $userId = null): Konsultasi
    {
        $pilihanJawabans = $this->resolvePilihanJawabans($jawaban);
        $bestRule = $this->findBestRule($pilihanJawabans);

        return DB::transaction(function () use ($pilihanJawabans, $bestRule, $userId) {
            $konsultasi = Konsultasi::create([
                'user_id' => $userId,
                'jawaban_json' => $pilihanJawabans
                    ->mapWithKeys(fn (PilihanJawaban $pilihan) => [
                        $pilihan->pertanyaan->kode => $pilihan->kode,
                    ])
                    ->all(),
                'hasil_tanaman_id' => $bestRule?->tanaman_id,
                'alasan' => $this->buildAlasan($bestRule),
            ]);

            $pilihanJawabans->each(function (PilihanJawaban $pilihan) use ($konsultasi) {
                KonsultasiDetail::create([
                    'konsultasi_id' => $konsultasi->id,
                    'pertanyaan_id' => $pilihan->pertanyaan_id,
                    'pilihan_jawaban_id' => $pilihan->id,
                ]);
            });

            return $konsultasi->load(['hasilTanaman', 'details.pertanyaan', 'details.pilihanJawaban']);
        });
    }

    private function buildAlasan(?Rule $rule): array
    {
        if (! $rule) {
            return [
                'message' => 'Belum ada rule yang cocok dengan jawaban konsultasi.',
            ];
        }

        return [
            'kode_rule' => $rule->kode_rule,
            'description' => $rule->description,
            'conditions' => $rule->conditions->map(fn ($condition) => [
                'kode_pertanyaan' => $condition->pilihanJawaban->pertanyaan->kode,
                'pertanyaan' => $condition->pilihanJawaban->pertanyaan->teks,
                'kode_jawaban' => $condition->pilihanJawaban->kode,
                'jawaban' => $condition->pilihanJawaban->jawaban,
            ])->values()->all(),
        ];
    }
}
