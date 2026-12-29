<?php
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Managedinstalls_model::class, function (Faker\Generator $faker) {

    $type = $faker->randomElement(['munki', 'munki', 'munki', 'applesus']);

    if ($type === 'munki') {
        $installs = [
            ['GoogleChrome', 'Google Chrome', '131.0.6778.85'],
            ['Firefox', 'Firefox', '133.0'],
            ['Slack', 'Slack', '4.41.105'],
            ['zoomus', 'Zoom', '6.2.6'],
            ['MicrosoftOffice365', 'Microsoft Office 365', '16.89.1'],
            ['CrowdStrikeFalcon', 'CrowdStrike Falcon', '7.18.19105'],
            ['OktaVerify', 'Okta Verify', '9.27.0'],
            ['munkitools', 'Munki Tools', '6.6.5'],
            ['ManagedSoftwareCenter', 'Managed Software Center', '6.6.5'],
            ['AdobeCreativeCloud', 'Adobe Creative Cloud', '6.4.0.361'],
            ['FileMakerPro21', 'FileMaker Pro 21', '21.0.2.200'],
            ['1Password', '1Password', '8.10.46'],
            ['DetectXSwift', 'DetectX Swift', '1.098'],
            ['Python3', 'Python 3', '3.12.7'],
            ['SelfService', 'Self Service', '11.15.0'],
        ];
    } else {
        $installs = [
            ['031-12345', 'macOS Sequoia 15.2 Update', '15.2'],
            ['031-67890', 'Safari 18.2', '18.2'],
            ['031-11111', 'Security Update 2024-001', '15.2'],
            ['031-22222', 'Command Line Tools for Xcode 16.2', '16.2'],
        ];
    }

    list($name, $display_name, $version) = $faker->randomElement($installs);

    return [
        'name' => $name,
        'display_name' => $display_name,
        'version' => $version,
        'size' => $faker->numberBetween(50_000_000, 2_000_000_000),
        'installed' => $faker->numberBetween(50_000_000, 2_000_000_000),
        'status' => $faker->randomElement(['installed', 'installed', 'installed', 'pending_install', 'install_succeeded']),
        'type' => $type,
        'munki_timestamp' => $faker->dateTimeBetween('-3 months')->format('U'),
        'developer' => $type === 'applesus' ? 'Apple' : $faker->randomElement(['Google', 'Mozilla', 'Microsoft', 'Zoom', 'Adobe', '']),
        'optional_install' => $faker->boolean(20) ? 1 : 0,
    ];
});
