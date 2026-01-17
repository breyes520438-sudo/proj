<?php
function run_kmeans($data, $k = 3, $iterations = 100) {
    $centroids = [];
    $clusters = [];

    // Randomly select initial centroids
    $keys = array_rand($data, $k);
    foreach ($keys as $key) {
        $centroids[] = $data[$key];
    }

    for ($i = 0; $i < $iterations; $i++) {
        $clusters = array_fill(0, $k, []);

        // Assign points to closest centroid
        foreach ($data as $point) {
            $distances = array_map(function($centroid) use ($point) {
                return euclidean_distance($point, $centroid);
            }, $centroids);

            $closest = array_keys($distances, min($distances))[0];
            $clusters[$closest][] = $point;
        }

        // Recalculate centroids
        foreach ($clusters as $i => $cluster) {
            if (count($cluster) === 0) continue;

            $new_centroid = [];
            $dimensions = count($cluster[0]);
            for ($d = 0; $d < $dimensions; $d++) {
                $sum = 0;
                foreach ($cluster as $point) {
                    $sum += $point[$d];
                }
                $new_centroid[] = $sum / count($cluster);
            }
            $centroids[$i] = $new_centroid;
        }
    }

    return $clusters;
}

function euclidean_distance($point1, $point2) {
    $sum = 0;
    for ($i = 0; $i < count($point1); $i++) {
        $sum += pow($point1[$i] - $point2[$i], 2);
    }
    return sqrt($sum);
}
?>
