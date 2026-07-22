<?php

namespace App\Services;

class MemoryGamesService{

    /**
     * Generate a shuffled 4x4 memory board.
     */

    public function generateboard() :array{

      // 8 pairs
        $values = [
            '🍎','🍌','🍇','🍉',
            '🍒','🥝','🍍','🥥'
        ];

        $cards = array_merge($values, $values); // duplicate for pairs

        suffle($cards); // shuffle the cards

        $board = [];

        foreach($cards as $index =>$value){

            $board[] = [
                'id' => $index,
                'value' => $value,
                'flipped' => false,
                'matched' => false
            ];
        }

        return $board;
    }

}

?>