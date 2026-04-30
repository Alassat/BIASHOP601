<?php

class GeneticAlgorithm {

    private array $products;
    private array $mergedData;
    private array $productMap = [];

    public function __construct(array $products, array $mergedData) {
        $this->products   = $products;
        $this->mergedData = $mergedData;
        foreach ($products as $p) {
            $this->productMap[(int)$p['product_id']] = $p;
        }
    }

    private function buildUserProfile(int $userId): array {
        $seen       = [];
        $categories = [];
        $prices     = [];

        foreach ($this->mergedData as $row) {
            if ((int)$row['user_id'] !== $userId) continue;
            $pid    = (int)$row['product_id'];
            $seen[] = $pid;
            if ($row['score'] > 0 && isset($this->productMap[$pid])) {
                $p            = $this->productMap[$pid];
                $categories[] = $p['category'];
                $prices[]     = (float)$p['price'];
            }
        }

        $freq = array_count_values($categories);
        arsort($freq);
        $favCategories = array_keys($freq);
        $avgPrice      = count($prices) > 0 ? array_sum($prices) / count($prices) : 1000.0;

        return [array_unique($seen), $favCategories, $avgPrice];
    }

    private function fitness(array $chromosome, array $favCategories, float $avgPrice): float {
        $score = 0.0;
        foreach ($chromosome as $pid) {
            if (!isset($this->productMap[$pid])) continue;
            $p = $this->productMap[$pid];

            $topTwo = array_slice($favCategories, 0, 2);
            if (!empty($topTwo) && in_array($p['category'], $topTwo)) {
                $score += 5;
            } elseif (in_array($p['category'], $favCategories)) {
                $score += 2;
            }

            $diff = abs((float)$p['price'] - $avgPrice);
            if ($diff < 200)      $score += 3;
            elseif ($diff < 500)  $score += 1;
        }
        return $score;
    }

    private function createChromosome(array $available, int $n): array {
        shuffle($available);
        return array_slice($available, 0, min($n, count($available)));
    }

    private function crossover(array $p1, array $p2): array {
        $point = rand(1, max(1, count($p1) - 1));
        $child = array_slice($p1, 0, $point);
        foreach ($p2 as $gene) {
            if (!in_array($gene, $child)) {
                $child[] = $gene;
                if (count($child) === count($p1)) break;
            }
        }
        return $child;
    }

    private function mutate(array $chromosome, array $available, float $rate = 0.2): array {
        $chrom   = $chromosome;
        $options = array_values(array_diff($available, $chrom));

        for ($i = 0; $i < count($chrom); $i++) {
            if ((mt_rand() / mt_getrandmax()) < $rate && count($options) > 0) {
                $idx      = array_rand($options);
                $chrom[$i] = $options[$idx];
                $options  = array_values(array_diff($available, $chrom));
            }
        }
        return $chrom;
    }

    public function recommend(int $userId, int $n = 5, int $popSize = 25, int $generations = 35): array {
        [$seen, $favCategories, $avgPrice] = $this->buildUserProfile($userId);

        $allIds    = array_map('intval', array_column($this->products, 'product_id'));
        $available = array_values(array_diff($allIds, $seen));

        if (count($available) === 0) return [];
        if (count($available) <= $n) {
            return array_map(fn($id) => $this->productMap[$id], $available);
        }

        $population = [];
        for ($i = 0; $i < $popSize; $i++) {
            $population[] = $this->createChromosome($available, $n);
        }

        for ($gen = 0; $gen < $generations; $gen++) {
            $scores = array_map(fn($c) => $this->fitness($c, $favCategories, $avgPrice), $population);

            // Tournament selection
            $newPop = [];
            for ($i = 0; $i < $popSize; $i++) {
                $indices = (array) array_rand(array_fill(0, $popSize, 0), min(4, $popSize));
                $winner  = $indices[0];
                foreach ($indices as $idx) {
                    if ($scores[$idx] > $scores[$winner]) $winner = $idx;
                }
                $newPop[] = $population[$winner];
            }

            // Crossover
            for ($i = 0; $i < $popSize - 1; $i += 2) {
                if ((mt_rand() / mt_getrandmax()) < 0.75) {
                    $newPop[$i] = $this->crossover($newPop[$i], $newPop[$i + 1]);
                }
            }

            // Mutation
            $population = array_map(fn($c) => $this->mutate($c, $available), $newPop);
        }

        $scores = array_map(fn($c) => $this->fitness($c, $favCategories, $avgPrice), $population);
        $bestIdx = array_search(max($scores), $scores);
        $best    = $population[$bestIdx];

        $result = [];
        foreach ($best as $pid) {
            if (!isset($this->productMap[$pid])) continue;
            $p = $this->productMap[$pid];
            $matchScore = 0;
            $topTwo = array_slice($favCategories, 0, 2);
            if (!empty($topTwo) && in_array($p['category'], $topTwo)) $matchScore += 5;
            elseif (in_array($p['category'], $favCategories)) $matchScore += 2;
            $diff = abs((float)$p['price'] - $avgPrice);
            if ($diff < 200) $matchScore += 3;
            elseif ($diff < 500) $matchScore += 1;

            $p['match_score']    = $matchScore;
            $p['max_score']      = 8;
            $p['fav_categories'] = $favCategories;
            $result[] = $p;
        }

        usort($result, fn($a, $b) => $b['match_score'] - $a['match_score']);
        return $result;
    }
}
