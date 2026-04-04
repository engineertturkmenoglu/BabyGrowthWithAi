<?php

/**
 * Baby Teething Schedule (Dis Cikarma Takvimi)
 * Based on average teething timeline
 * Each tooth has: name, position, avg_month, range_start, range_end
 */
return [
    // Alt dişler (Lower teeth)
    ['name' => 'Alt Orta Kesici (Sag)', 'position' => 'lower_central_right', 'group' => 'lower', 'avg_month' => 6, 'range_start' => 4, 'range_end' => 10, 'order' => 1],
    ['name' => 'Alt Orta Kesici (Sol)', 'position' => 'lower_central_left', 'group' => 'lower', 'avg_month' => 6, 'range_start' => 4, 'range_end' => 10, 'order' => 2],

    // Üst dişler (Upper teeth)
    ['name' => 'Ust Orta Kesici (Sag)', 'position' => 'upper_central_right', 'group' => 'upper', 'avg_month' => 8, 'range_start' => 6, 'range_end' => 12, 'order' => 3],
    ['name' => 'Ust Orta Kesici (Sol)', 'position' => 'upper_central_left', 'group' => 'upper', 'avg_month' => 8, 'range_start' => 6, 'range_end' => 12, 'order' => 4],

    // Üst yan kesiciler
    ['name' => 'Ust Yan Kesici (Sag)', 'position' => 'upper_lateral_right', 'group' => 'upper', 'avg_month' => 10, 'range_start' => 8, 'range_end' => 14, 'order' => 5],
    ['name' => 'Ust Yan Kesici (Sol)', 'position' => 'upper_lateral_left', 'group' => 'upper', 'avg_month' => 10, 'range_start' => 8, 'range_end' => 14, 'order' => 6],

    // Alt yan kesiciler
    ['name' => 'Alt Yan Kesici (Sag)', 'position' => 'lower_lateral_right', 'group' => 'lower', 'avg_month' => 12, 'range_start' => 8, 'range_end' => 16, 'order' => 7],
    ['name' => 'Alt Yan Kesici (Sol)', 'position' => 'lower_lateral_left', 'group' => 'lower', 'avg_month' => 12, 'range_start' => 8, 'range_end' => 16, 'order' => 8],

    // İlk azı dişleri (First molars)
    ['name' => 'Ust 1. Azi (Sag)', 'position' => 'upper_first_molar_right', 'group' => 'upper', 'avg_month' => 14, 'range_start' => 12, 'range_end' => 18, 'order' => 9],
    ['name' => 'Ust 1. Azi (Sol)', 'position' => 'upper_first_molar_left', 'group' => 'upper', 'avg_month' => 14, 'range_start' => 12, 'range_end' => 18, 'order' => 10],
    ['name' => 'Alt 1. Azi (Sag)', 'position' => 'lower_first_molar_right', 'group' => 'lower', 'avg_month' => 14, 'range_start' => 12, 'range_end' => 18, 'order' => 11],
    ['name' => 'Alt 1. Azi (Sol)', 'position' => 'lower_first_molar_left', 'group' => 'lower', 'avg_month' => 14, 'range_start' => 12, 'range_end' => 18, 'order' => 12],

    // Köpek dişleri (Canines)
    ['name' => 'Ust Kopek Disi (Sag)', 'position' => 'upper_canine_right', 'group' => 'upper', 'avg_month' => 18, 'range_start' => 16, 'range_end' => 22, 'order' => 13],
    ['name' => 'Ust Kopek Disi (Sol)', 'position' => 'upper_canine_left', 'group' => 'upper', 'avg_month' => 18, 'range_start' => 16, 'range_end' => 22, 'order' => 14],
    ['name' => 'Alt Kopek Disi (Sag)', 'position' => 'lower_canine_right', 'group' => 'lower', 'avg_month' => 18, 'range_start' => 16, 'range_end' => 22, 'order' => 15],
    ['name' => 'Alt Kopek Disi (Sol)', 'position' => 'lower_canine_left', 'group' => 'lower', 'avg_month' => 18, 'range_start' => 16, 'range_end' => 22, 'order' => 16],

    // İkinci azı dişleri (Second molars)
    ['name' => 'Ust 2. Azi (Sag)', 'position' => 'upper_second_molar_right', 'group' => 'upper', 'avg_month' => 26, 'range_start' => 22, 'range_end' => 33, 'order' => 17],
    ['name' => 'Ust 2. Azi (Sol)', 'position' => 'upper_second_molar_left', 'group' => 'upper', 'avg_month' => 26, 'range_start' => 22, 'range_end' => 33, 'order' => 18],
    ['name' => 'Alt 2. Azi (Sag)', 'position' => 'lower_second_molar_right', 'group' => 'lower', 'avg_month' => 26, 'range_start' => 22, 'range_end' => 33, 'order' => 19],
    ['name' => 'Alt 2. Azi (Sol)', 'position' => 'lower_second_molar_left', 'group' => 'lower', 'avg_month' => 26, 'range_start' => 22, 'range_end' => 33, 'order' => 20],
];
