<?php

if (!function_exists('isAppsName')) {
    function isAppsName()
    {
        return config('app.apps_name');
    }
}

// if (!function_exists('currentSubsidiary')) {
//     function currentSubsidiary()
//     {
//         return config('app.subsidiary'); // SAMPLE: PT.CGL
//     }
// }

// if (!function_exists('currentSubsidiaryId')) {
//     function currentSubsidiaryId()
//     {
//         return config('app.subsidiary_id'); // SAMPLE: 26
//     }
// }

// if (!function_exists('currentSubsidiaryName')) {
//     function currentSubsidiaryName()
//     {
//         return config('app.subsidiary_name'); // SAMPLE: CGL
//     }
// }
