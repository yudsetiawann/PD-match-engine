<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Game;
use Illuminate\Support\Facades\DB;

class BracketService
{
    public function generate(Category $category)
    {
        $ongoingOrFinished = $category->games()
            ->where('status', '!=', 'scheduled')
            ->exists();

        if ($ongoingOrFinished && $category->status === 'active') {
            throw new \Exception("BAHAYA: Kategori ini sedang dipertandingkan! Tidak bisa reset bagan sembarangan. Hapus manual data match jika ingin mengulang.");
        }

        // 1. Reset bagan lama jika ada
        $category->games()->delete();

        // 2. Ambil peserta (acak urutan agar adil)
        $participants = $category->participants()->inRandomOrder()->get();
        $count = $participants->count();

        if ($count < 2) {
            throw new \Exception("Peserta kurang dari 2, tidak bisa buat bagan.");
        }

        // 3. Hitung ukuran bagan (2, 4, 8, 16, 32...)
        // Logika: Cari pangkat 2 terdekat yang >= jumlah peserta
        $bracketSize = pow(2, ceil(log($count, 2)));
        $totalRounds = log($bracketSize, 2);

        DB::beginTransaction();
        try {
            // 4. GENERATE STRUKTUR MATCH (Tanpa Peserta dulu)
            // Kita buat dari Round 1 sampai Final
            $games = [];

            // Loop per Ronde (1, 2, 3...)
            for ($r = 1; $r <= $totalRounds; $r++) {
                $matchesInRound = $bracketSize / pow(2, $r);

                for ($m = 1; $m <= $matchesInRound; $m++) {
                    $game = Game::create([
                        'category_id' => $category->id,
                        'round_number' => $r,
                        'match_number' => $m,
                        'status' => 'scheduled',
                    ]);

                    // Simpan referensi untuk linking
                    $games[$r][$m] = $game;

                    // LINKING: Jika bukan ronde 1, kita update match di ronde sebelumnya
                    // Agar match ronde sebelumnya tahu "Next Match"-nya kemana
                    if ($r > 1) {
                        // Rumus Bracket:
                        // Match M di Round R berasal dari Match (M*2 - 1) dan (M*2) di Round R-1
                        // Contoh: Final (R3, M1) berasal dari Semifinal (R2, M1) dan (R2, M2)

                        $prevRound = $r - 1;

                        // Slot 1 (Match Ganjil di ronde sebelumnya)
                        $prevMatch1 = $games[$prevRound][($m * 2) - 1];
                        $prevMatch1->update([
                            'next_game_id' => $game->id,
                            'next_game_slot' => 1
                        ]);

                        // Slot 2 (Match Genap di ronde sebelumnya)
                        $prevMatch2 = $games[$prevRound][$m * 2];
                        $prevMatch2->update([
                            'next_game_id' => $game->id,
                            'next_game_slot' => 2
                        ]);
                    }
                }
            }

            // 5. MASUKKAN PESERTA KE RONDE 1
            // Logika Distribusi BYE:
            // Jumlah BYE = BracketSize - JumlahPeserta
            // Kita pasangkan BYE vs Peserta dulu, sisanya Peserta vs Peserta.

            $numByes = $bracketSize - $count;
            $round1Games = $games[1]; // Array match ronde 1

            $participantIndex = 0;

            foreach ($round1Games as $match) {
                // Ambil Match Model
                $game = Game::find($match->id) ?? $match; // Reload if needed or use instance

                // --- SLOT 1 ---
                if ($participantIndex < $count) {
                    $p1 = $participants[$participantIndex];
                    $game->participant_1_id = $p1->id;
                    $participantIndex++;
                }

                // --- SLOT 2 ---
                // Cek apakah slot ini harus diisi BYE?
                // Kita punya jatah $numByes. Jika masih punya jatah, jadikan lawan BYE.
                if ($numByes > 0) {
                    // Kena BYE
                    $game->participant_2_id = null; // Kosong
                    $game->is_bye = true;

                    // AUTO WIN LOGIC
                    $game->winner_id = $game->participant_1_id; // P1 Menang otomatis
                    $game->status = 'completed';

                    // Kurangi jatah BYE
                    $numByes--;
                } else {
                    // Lawan Peserta Asli
                    if ($participantIndex < $count) {
                        $p2 = $participants[$participantIndex];
                        $game->participant_2_id = $p2->id;
                        $participantIndex++;
                    }
                }

                $game->save();

                // KHUSUS BYE: Lemparkan Pemenang ke Ronde Berikutnya SEKARANG JUGA
                if ($game->is_bye && $game->next_game_id) {
                    $nextGame = Game::find($game->next_game_id);
                    if ($game->next_game_slot == 1) {
                        $nextGame->participant_1_id = $game->winner_id;
                    } else {
                        $nextGame->participant_2_id = $game->winner_id;
                    }
                    $nextGame->save();
                }
            }

            // Update Status Kategori
            $category->update(['status' => 'active']);

            DB::commit();
            return "Sukses! Bagan terbentuk dengan ukuran $bracketSize slot.";
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateWinner(Game $game, $winnerId)
    {
        // 1. Validasi Dasar
        if ($game->status === 'completed') {
            throw new \Exception("Pertandingan ini sudah selesai, tidak bisa diubah.");
        }

        if ($winnerId != $game->participant_1_id && $winnerId != $game->participant_2_id) {
            throw new \Exception("Peserta yang dipilih bukan bagian dari pertandingan ini.");
        }

        DB::beginTransaction();
        try {
            // 2. Simpan Pemenang di Game saat ini
            $game->update([
                'winner_id' => $winnerId,
                'status' => 'completed'
            ]);

            // 3. Cek apakah ada pertandingan selanjutnya? (Bukan Final)
            if ($game->next_game_id) {
                $nextGame = Game::find($game->next_game_id);

                // 4. Masukkan pemenang ke slot yang sesuai di pertandingan selanjutnya
                if ($game->next_game_slot == 1) {
                    $nextGame->update(['participant_1_id' => $winnerId]);
                } else {
                    $nextGame->update(['participant_2_id' => $winnerId]);
                }
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function removeWinner(Game $game)
    {
        // 1. Cek apakah match ini memang sudah selesai?
        if ($game->status !== 'completed') {
            return; // Tidak ada yang perlu dibatalkan
        }

        // 2. Cek Match Selanjutnya (Next Game)
        if ($game->next_game_id) {
            $nextGame = Game::find($game->next_game_id);

            // SECURITY CHECK:
            // Jika match selanjutnya SUDAH ADA PEMENANGNYA, kita tidak boleh undo match ini.
            // Operator harus undo match selanjutnya dulu (mundur berurutan).
            if ($nextGame->winner_id) {
                throw new \Exception("TIDAK BISA BATAL: Pertandingan di babak selanjutnya sudah selesai. Batalkan babak selanjutnya terlebih dahulu.");
            }

            // 3. Hapus peserta dari match selanjutnya
            if ($game->next_game_slot == 1) {
                $nextGame->update(['participant_1_id' => null]);
            } else {
                $nextGame->update(['participant_2_id' => null]);
            }
        }

        // 4. Reset Match Ini
        $game->update([
            'winner_id' => null,
            'status' => 'scheduled' // Kembalikan ke status belum main
        ]);
    }

    public function reset(Category $category)
    {
        // Cek apakah ada pertandingan yang sudah berjalan (skor masuk)
        $hasOngoing = $category->games()
            ->where('status', '!=', 'scheduled')
            ->exists();

        if ($hasOngoing) {
            throw new \Exception("Gagal Reset: Pertandingan sudah berjalan! Hapus hasil pertandingan satu per satu jika ingin mereset total.");
        }

        DB::beginTransaction();
        try {
            // 1. Hapus semua game terkait kategori ini
            $category->games()->delete();

            // 2. Kembalikan status kategori jadi OPEN
            $category->update(['status' => 'open']);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
