<?php

/**
 * ███████╗██████╗░░█████╗░░██████╗████████╗███╗░░██╗███████╗████████╗░██╗░░░░░░░██╗░█████╗░██████╗░██╗░░██╗
 * ██╔════╝██╔══██╗██╔══██╗██╔════╝╚══██╔══╝████╗░██║██╔════╝╚══██╔══╝░██║░░██╗░░██║██╔══██╗██╔══██╗██║░██╔╝
 * █████╗░░██████╔╝██║░░██║╚█████╗░░░░██║░░░██╔██╗██║█████╗░░░░░██║░░░░╚██╗████╗██╔╝██║░░██║██████╔╝█████═╝░
 * ██╔══╝░░██╔══██╗██║░░██║░╚═══██╗░░░██║░░░██║╚████║██╔══╝░░░░░██║░░░░░████╔═████║░██║░░██║██╔══██╗██╔═██╗░
 * ██║░░░░░██║░░██║╚█████╔╝██████╔╝░░░██║░░░██║░╚███║███████╗░░░██║░░░░░╚██╔╝░╚██╔╝░╚█████╔╝██║░░██║██║░╚██╗
 * ╚═╝░░░░░╚═╝░░╚═╝░╚════╝░╚═════╝░░░░╚═╝░░░╚═╝░░╚══╝╚══════╝░░░╚═╝░░░░░░╚═╝░░░╚═╝░░░╚════╝░╚═╝░░╚═╝╚═╝░░╚═╝
 *  Copyright (c) 2026-2027 FrostNetwork
 *  Created by FrostTeam.
 *
 *  This file is part of FrostCoreV2 and is protected by copyright law.
 *  Unauthorized reproduction, distribution, or modification of this file
 *  or any part of FrostNetwork software is strictly prohibited and may result
 *  in severe civil and criminal penalties.
 *
 *  By using this software, you agree to the terms and conditions outlined in the EULA.
 *  If you do not agree to these terms, you must not use this software.
 */

declare(strict_types=1);

namespace FrostNetwork\SkyblockCore\utils;

use Generator;
use pocketmine\utils\Binary;
use pocketmine\utils\Random;

final class WeightedRandom
{
    private Random $random;

    /** @var float[] */
    private array $probabilities = [];

    /** @var int[] */
    private array $aliases;

    /**
     * @var T[]
     *
     * @phpstan-var T[]
     */
    private array $indexes = [];

    public function __construct() {}

    public function setup(): void
    {
        $probabilities_c = $this->count();
        if (0 === $probabilities_c) {
            return;
        }

        $this->random = new Random(Binary::readLong(Binary::writeInt(mt_rand()).Binary::writeInt(mt_rand())));
        $this->aliases = [];

        $this->normalize();

        $average = 1.0 / $probabilities_c;
        $probabilities = $this->probabilities;

        $small = [];
        $large = [];

        for ($i = 0; $i < $probabilities_c; ++$i) {
            if ($probabilities[$i] >= $average) {
                $large[] = $i;
            } else {
                $small[] = $i;
            }
        }

        /*
         * As a note: in the mathematical specification of the algorithm, we
         * will always exhaust the small list before the big list.  However,
         * due to floating point inaccuracies, this is not necessarily true.
         * Consequently, this inner loop (which tries to pair small and large
         * elements) will have to check that both lists aren't empty.
         */
        while (count($small) > 0 && count($large) > 0) {
            // Get the index of the small and the large probabilities.
            $less = array_pop($small);
            $more = array_pop($large);

            /*
             * These probabilities have not yet been scaled up to be such that
             * 1/n is given weight 1.0.  We do this here instead.
             */
            $this->probabilities[$less] = $probabilities[$less] * $probabilities_c;
            $this->aliases[$less] = $more;

            /*
             * Decrease the probability of the larger one by the appropriate
             * amount.
             */
            $probabilities[$more] = ($probabilities[$more] + $probabilities[$less]) - $average;

            /*
             * If the new probability is less than the average, add it into the
             * small list; otherwise add it to the large list.
             */
            if ($probabilities[$more] >= 1.0 / $probabilities_c) {
                $large[] = $more;
            } else {
                $small[] = $more;
            }
        }

        /*
         * At this point, everything is in one list, which means that the
         * remaining probabilities should all be 1/n.  Based on this, set them
         * appropriately.  Due to numerical issues, we can't be sure which
         * stack will hold the entries, so we empty both.
         */
        while (count($small) > 0) {
            $this->probabilities[array_pop($small)] = 1.0;
        }
        while (count($large) > 0) {
            $this->probabilities[array_pop($large)] = 1.0;
        }
    }

    /**
     * @param T $value
     *
     * @phpstan-param T $value
     */
    public function add(mixed $value, float $weight): void
    {
        $this->probabilities[] = $weight;
        $this->indexes[] = $value;
    }

    public function count(): int
    {
        return count($this->probabilities);
    }

    /**
     * @return \Generator<T>
     *
     * @phpstan-return Generator<T>
     */
    public function generate(int $count): \Generator
    {
        foreach ($this->generateIndexes($count) as $index) {
            $value = $this->indexes[$index];
            if (is_object($value)) {
                yield clone $value;
            } else {
                yield $value;
            }
        }
    }

    private function normalize(): void
    {
        $sum = array_sum($this->probabilities);
        foreach ($this->probabilities as &$weight) {
            $weight /= $sum;
        }
    }

    /**
     * @return \Generator<int>
     */
    private function generateIndexes(int $count): \Generator
    {
        $probabilities_c = count($this->probabilities);
        if ($probabilities_c > 0) {
            while (--$count >= 0) {
                $index = $this->random->nextBoundedInt($probabilities_c);

                yield $this->random->nextFloat() <= $this->probabilities[$index] ? $index : $this->aliases[$index];
            }
        }
    }
}
