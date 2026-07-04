<?php

namespace Database\Seeders;

use App\Models\PilihanJawaban;
use App\Models\Rule;
use App\Models\Tanaman;
use Illuminate\Database\Seeder;

class RuleSeeder extends Seeder
{
    public function run(): void
    {
        $rules = [
            [
                'kode_rule' => 'R001',
                'tanaman' => 'Lidah Mertua',
                'description' => 'Cocok untuk indoor, cahaya rendah, dan pemilik yang jarang menyiram.',
                'conditions' => ['P1A', 'P2A', 'P3A'],
            ],
            [
                'kode_rule' => 'R002',
                'tanaman' => 'Sirih Gading',
                'description' => 'Cocok untuk indoor dengan cahaya sedang dan perawatan rutin ringan.',
                'conditions' => ['P1A', 'P2B', 'P3B'],
            ],
            [
                'kode_rule' => 'R003',
                'tanaman' => 'Kaktus Mini',
                'description' => 'Cocok untuk meja kerja, cahaya terang, budget hemat, dan penyiraman jarang.',
                'conditions' => ['P1C', 'P2C', 'P3A', 'P4A'],
            ],
        ];

        foreach ($rules as $ruleData) {
            $tanaman = Tanaman::where('nama', $ruleData['tanaman'])->firstOrFail();
            $rule = Rule::updateOrCreate(
                ['kode_rule' => $ruleData['kode_rule']],
                [
                    'description' => $ruleData['description'],
                    'tanaman_id' => $tanaman->id,
                ]
            );

            $conditionIds = PilihanJawaban::whereIn('kode', $ruleData['conditions'])->pluck('id', 'kode');

            foreach ($ruleData['conditions'] as $index => $kodeJawaban) {
                $rule->conditions()->updateOrCreate(
                    ['pilihan_jawaban_id' => $conditionIds[$kodeJawaban]],
                    ['urutan' => $index + 1]
                );
            }
        }
    }
}
